<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Requests\UpdateSettingsRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data) {
            return User::create([
                'name' => $data['name'],
                'email' => strtolower($data['email']),
                'password' => $data['password'],
                'theme' => 'light',
                'daily_study_goal_minutes' => 60,
                'notification_preferences' => User::DEFAULT_NOTIFICATION_PREFERENCES,
            ]);
        });

        $token = $user->createToken('studyflow-web')->plainTextToken;

        return $this->created([
            'user' => new UserResource($user),
            'token' => $token,
        ], 'Account created successfully. Welcome to StudyFlow!');
    }

    public function login(LoginRequest $request)
    {
        $data = $request->validated();
        $user = User::where('email', strtolower($data['email']))->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The email or password is incorrect.'],
            ]);
        }

        $token = $user->createToken('studyflow-web')->plainTextToken;

        return $this->ok([
            'user' => new UserResource($user),
            'token' => $token,
        ], 'Welcome back, '.$user->name.'!');
    }

    public function logout(Request $request)
    {
        $token = $request->user()->currentAccessToken();
        if ($token) {
            $token->delete();
        }

        return $this->ok(null, 'You have been logged out.');
    }

    public function user(Request $request)
    {
        return $this->ok(new UserResource($request->user()->fresh()));
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $data = $request->validated();
        $user = $request->user();
        $user->update([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
        ]);

        return $this->ok(new UserResource($user->fresh()), 'Profile updated successfully.');
    }

    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'avatar.mimes' => 'The profile image must be a JPG, PNG or WEBP file.',
            'avatar.max' => 'The profile image must not be larger than 2 MB.',
        ]);

        $user = $request->user();
        $oldPath = $user->avatar_path;

        $path = $request->file('avatar')->store('avatars/'.$user->id, 'public');

        DB::transaction(function () use ($user, $path) {
            $user->update(['avatar_path' => $path]);
        });

        if ($oldPath && $oldPath !== $path) {
            Storage::disk('public')->delete($oldPath);
        }

        return $this->ok(new UserResource($user->fresh()), 'Profile image updated.');
    }

    public function deleteAvatar(Request $request)
    {
        $user = $request->user();
        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
            $user->update(['avatar_path' => null]);
        }

        return $this->ok(new UserResource($user->fresh()), 'Profile image removed.');
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        $data = $request->validated();
        $user = $request->user();

        if (! Hash::check($data['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['The current password is incorrect.'],
            ]);
        }

        DB::transaction(function () use ($user, $data) {
            $user->update(['password' => $data['password']]);
            // Revoke all other sessions/tokens for safety
            $currentId = $user->currentAccessToken()?->id;
            $user->tokens()->when($currentId, fn ($q) => $q->where('id', '!=', $currentId))->delete();
        });

        return $this->ok(null, 'Password changed successfully.');
    }

    public function updateSettings(UpdateSettingsRequest $request)
    {
        $data = $request->validated();
        $user = $request->user();

        if (array_key_exists('theme', $data)) {
            $user->theme = $data['theme'];
        }
        if (array_key_exists('daily_study_goal_minutes', $data)) {
            $user->daily_study_goal_minutes = (int) $data['daily_study_goal_minutes'];
        }
        if (array_key_exists('notification_preferences', $data)) {
            $merged = $user->notificationPrefs();
            foreach ($data['notification_preferences'] as $key => $value) {
                if (array_key_exists($key, $merged)) {
                    $merged[$key] = (bool) $value;
                }
            }
            $user->notification_preferences = $merged;
        }
        $user->save();

        return $this->ok(new UserResource($user->fresh()), 'Settings saved successfully.');
    }

    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $email = strtolower($request->validated('email'));
        $user = User::where('email', $email)->first();

        $responseData = null;

        if ($user) {
            $token = Password::broker()->createToken($user);
            $frontend = rtrim(config('app.frontend_url'), '/');
            $resetUrl = $frontend.'/reset-password.html?token='.urlencode($token).'&email='.urlencode($user->email);

            try {
                $user->notify(new ResetPasswordNotification($resetUrl));
            } catch (Throwable $e) {
                report($e);
            }

            // In local development (debug mode) the reset link is returned so the
            // flow can be tested without a real mail server. Never enabled in production.
            if (config('app.debug')) {
                $responseData = [
                    'reset_url' => $resetUrl,
                    'token' => $token,
                ];
            }
        }

        return $this->ok($responseData, 'If that email is registered, we have sent a password reset link.');
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $data = $request->validated();

        $status = Password::broker()->reset(
            [
                'email' => strtolower($data['email']),
                'token' => $data['token'],
                'password' => $data['password'],
                'password_confirmation' => $request->input('password_confirmation'),
            ],
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                $user->tokens()->delete();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => [__($status)],
            ]);
        }

        return $this->ok(null, 'Your password has been reset. You can now log in.');
    }
}
