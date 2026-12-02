<?php

namespace App\Actions\Fortify;

use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    // Parent ka account sirf sahi aur abhi tak istemal na hone wale invite code se banta hai
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
            'invite_code' => ['required', 'string'],
        ])->validate();

        // Invite code andaze se dhoondne walon ko rokna: 10 minute mein 5 ghalat koshishein
        $limiterKey = 'invite-code:' . request()->ip();

        if (RateLimiter::tooManyAttempts($limiterKey, 5)) {
            $seconds = RateLimiter::availableIn($limiterKey);

            throw ValidationException::withMessages([
                'invite_code' => "Too many attempts. Please try again in {$seconds} seconds.",
            ]);
        }

        $inviteCode = Str::upper(trim($input['invite_code']));

        // Code ko lock karke, taake do log ek hi waqt mein ek hi code na le saken
        $user = DB::transaction(function () use ($input, $inviteCode) {
            $student = Student::where('invite_code', $inviteCode)
                ->whereNull('invite_code_used_at')
                ->lockForUpdate()
                ->first();

            if (!$student) {
                return null;
            }

            $user = User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => Hash::make($input['password']),
                'role' => 'parent',
                'status' => 'approved',
            ]);

            $student->update([
                'parent_id' => $user->id,
                'invite_code_used_at' => now(),
            ]);

            return $user;
        });

        if (!$user) {
            RateLimiter::hit($limiterKey, 600);

            throw ValidationException::withMessages([
                'invite_code' => 'Invalid or already used invite code.',
            ]);
        }

        return $user;
    }
}