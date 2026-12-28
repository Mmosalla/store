<?php

namespace Modules\Auth\Livewire;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Auth\Models\Otp;
use Modules\Auth\Services\OtpService;

class ForgetPassword extends Component
{
    public $CodeMode = null;
    public string $password;
    public string $mobile;
    public string $password_confirmation;
    public string $otp1 = '';
    public string $otp2 = '';
    public string $otp3 = '';
    public string $otp4 = '';
    public string $otp5 = '';
    public string $otp6 = '';
    public int $resendSeconds = 120;
    public ?int $resendAvailableAt = null;

    public function sendCode(OtpService $otpService): void
    {
        $this->validate([
            'mobile' => [
                'required',
                'regex:/^(?:(?:\+|00)?98|0)?9\d{9}$/'
            ],
        ]);

        $check = User::query()
            ->where('mobile', $this->mobile)
            ->first();
        if (!$check) {
            $this->dispatch('userNotExists');
            return;
        }

        $code = $otpService->generateOtpCode($this->mobile);
        Cache::put(
            'otp_resend:' . $this->mobile,
            now()->addSeconds(120)->timestamp,
            now()->addSeconds(120)
        );
        $this->updateResendTimer();
        $this->dispatch('sentOtpCode');
        $this->CodeMode = 1;
    }


    public function resetPassword()
    {
        $this->validate([
            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ]);
        if (
            blank($this->otp1) ||
            blank($this->otp2) ||
            blank($this->otp3) ||
            blank($this->otp4) ||
            blank($this->otp5) ||
            blank($this->otp6)
        ) {
            $this->addError('all_otp', 'لطفاً کد تأیید را کامل وارد کنید.');
            return;
        }

        $code = $this->otp1
            . $this->otp2
            . $this->otp3
            . $this->otp4
            . $this->otp5
            . $this->otp6;

        $otp = Otp::query()
            ->where('mobile', $this->mobile)
            ->where('code', $code)
            ->where('expired_at', '>', now())
            ->first();

        if (!$otp) {
            $this->dispatch('codeExpired');
            return;
        }

        $user = User::query()
            ->where('mobile', $this->mobile)
            ->first();

        if (!$user) {
            $this->dispatch('userNotExists');

            return;
        }

        $user->update([
            'password' => Hash::make($this->password),
        ]);

        $otp->delete();

        return $this->redirect(route('login'));
    }
    public function EditMobile(): void
    {
        $this->CodeMode = null;
    }

    public function resendOtp(OtpService $otpService): void
    {


        $key = 'otp_resend:' . $this->mobile;

        if (Cache::has($key)) {
            $this->updateResendTimer();
            return;
        }

        $code = $otpService->generateOtpCode($this->mobile);


        Cache::put(
            $key,
            now()->addSeconds(120)->timestamp,
            now()->addSeconds(120)
        );

        $this->updateResendTimer();

        $this->reset([
            'otp1',
            'otp2',
            'otp3',
            'otp4',
            'otp5',
            'otp6',
        ]);
    }

    public function updateResendTimer(): void
    {
        $key = 'otp_resend:' . $this->mobile;

        $this->resendAvailableAt = Cache::get($key);

        $this->resendSeconds = $this->resendAvailableAt
            ? max(0, $this->resendAvailableAt - now()->timestamp)
            : 0;
    }


    #[Layout('auth::components.layouts.master'), Title('بازیابی رمز عبور')]
    public function render(): view
    {
        return view('auth::livewire.forget-password');
    }
}
