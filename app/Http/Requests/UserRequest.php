<?php

namespace App\Http\Requests;

use App\Constants\RouteName;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Symfony\Component\HttpKernel\Exception\HttpException;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $routeName = $this->route()?->getName();

        return match($routeName) {
            RouteName::AUTH_LOGIN => $this->loginRules(),
            RouteName::AUTH_REGISTER => $this->registerRules(),
            RouteName::AUTH_RESET_PASSWORD_SEND,
            RouteName::AUTH_VERIFY_RESEND,
            RouteName::AUTH_MAGIC_LINK_SEND => $this->sendAuthEmailRules(),
            RouteName::AUTH_RESET_PASSWORD => $this->passwordRules(),
            default => throw new HttpException(500, sprintf('No route with name %s', $routeName)),
        };
    }

    private function loginRules(): array
    {
        return $this->sendAuthEmailRules();
    }

    private function registerRules(): array
    {
        return [
            'email' => 'required|email|unique:users,email',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'dob' => 'required|date',
            ...$this->passwordRules(),
        ];
    }

    private function sendAuthEmailRules() : array
    {
        return [
            'email' => 'required|email|exists:users,email',
        ];
    }

    private function passwordRules() : array
    {
        return [
            'password' => Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols(),
            //->uncompromised(),
            'confirm_password' => 'required|same:password',
        ];
    }
}
