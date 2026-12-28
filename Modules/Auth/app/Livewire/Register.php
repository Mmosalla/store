<?php

namespace Modules\Auth\Livewire;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Auth\Models\Otp;
use Modules\Auth\Services\OtpService;

class Register extends Component
{
    public  $username;
    public  $password;
    public  $password_confirmation;
    public $mobile;
    public string $otp1 = '';
    public string $otp2 = '';
    public string $otp3 = '';
    public string $otp4 = '';
    public string $otp5 = '';
    public string $otp6 = '';
    public int $resendSeconds = 120;
    public ?int $resendAvailableAt = null;
    public $CodeMode = false;

    public function sendOtp(OtpService $otpService): void
    {
        $this->validate([
            'mobile' => [
                'required',
                'regex:/^(?:(?:\+|00)?98|0)?9\d{9}$/'
            ],
            'username' => 'required',
            'password' => [
                'required',
                'min:8',
                'confirmed'
            ],
            'password_confirmation' => 'required'
        ]);

        $chek = User::query()
            ->where('mobile', $this->mobile)
            ->exists();
        if ($chek) {
            $this->dispatch('UserAlreadyRegistered');
            return;
        }
        $otpService->generateOtpCode($this->mobile);
        Cache::put(
            'otp_resend:' . $this->mobile,
            now()->addSeconds(120)->timestamp,
            now()->addSeconds(120)
        );
        $this->updateResendTimer();
        $this->dispatch('OtpCodeSent');
        $this->CodeMode = true;
    }

    public function creatUser(): void
    {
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
        $code = $this->otp1 . $this->otp2 . $this->otp3 . $this->otp4 . $this->otp5 . $this->otp6;

        $otp = Otp::query()
            ->where('mobile', $this->mobile)
            ->where('code', $code)
            ->where('expired_at', '>', now())
            ->first();
        if (!$otp) {
            $this->dispatch('codeExpired');
            return;
        }
        $user = User::query()->create([
            'mobile' => $this->mobile,
            'username' => $this->username,
            'password' => Hash::make($this->password),
            'mobile_verified_at' => now(),
        ]);
        Auth::login($user);
        session()->regenerate();
        $otp->delete();
//        $this->redirect(route('home'));
        dd('good');
    }
    public function resendOtp(OtpService $otpService): void
    {

        $key = 'otp_resend:' . $this->mobile;
        if (Cache::has($key)) {
            $this->updateResendTimer();
            return;
        }
        $otpService->generateOtpCode($this->mobile);

        Cache::put(
            $key,
            now()->addSeconds(120)->timestamp,
            now()->addSeconds(120)
        );
        $this->updateResendTimer();
        $this->dispatch('OtpCodeSent');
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

        $this->resendSeconds = $this->resendAvailableAt ? max(0, $this->resendAvailableAt - now()->timestamp)
            : 0;
    }
    public function editMobile(): void
    {
        $this->CodeMode = false;
        $this->reset([
            'username',
            'mobile',
            'otp1',
            'otp2',
            'otp3',
            'otp4',
            'otp5',
            'otp6',
            'password',
            'password_confirmation',
        ]);
    }

    #[Layout('auth::components.layouts.master'), Title('ثبت نام')]
    public function render(): view
    {
        return view('auth::livewire.register');
    }
}
