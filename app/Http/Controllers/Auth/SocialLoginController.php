<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\SocialAccount;
use Illuminate\Support\Str;
use Exception;

class SocialLoginController extends Controller
{
    public function redirect($provider)
    {
        // 지원하지 않는 프로바이더 차단
        if (!in_array($provider, ['kakao', 'naver', 'google'])) {
            abort(404);
        }

        return Socialite::driver($provider)->redirect();
    }

    public function callback($provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->user();
            // 로그
            Log::info('Social Access Token: '.$socialUser->token);

            DB::beginTransaction();

            // 소셜 계정 존재 여부 확인
            $socialAccount = SocialAccount::where('provider_name', $provider)
                ->where('provider_id', $socialUser->getId())
                ->first();

            if ($socialAccount) {
                // 기존 회원 로그인
                $user = $socialAccount->user;
                // 토큰 및 정보 갱신
                $socialAccount->update([
                    'token' => $socialUser->token,
                ]);
            } else {

                // 새 사용자 생성
                $user = User::create([
                    'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? '이름 없음',
                    'email' => $socialUser->getEmail(),
                    // 'avatar' => $socialUser->getAvatar(),
                    'password' => bcrypt(Str::random(16)), // 임의 비밀번호 생성
                    'email_verified_at' => now(),
                ]);

                // 소셜 계정 정보 생성
                SocialAccount::create([
                    'user_id' => $user->id,
                    'provider_name' => $provider,
                    'provider_id' => $socialUser->getId(),
                    'token' => $socialUser->token,
                ]);
            }

            Auth::login($user);

            DB::commit();

            return redirect()->intended('/');
        } catch (Exception $e) {
            DB::rollBack();
            
            // 서비스에서 별도의 오류 화면이나 로그 처리 가능
            return redirect('/login')->with('error', '로그인에 실패했습니다: ' . $e->getMessage());
        }
    }
}
