<h1>로그인</h1>

@if(session('error'))
    <div style="color:red;">{{ session('error') }}</div>
@endif

<a href="{{ route('social.redirect', ['provider' => 'kakao']) }}">카카오 로그인</a><br>
<a href="{{ route('social.redirect', ['provider' => 'naver']) }}">네이버 로그인</a><br>
<a href="{{ route('social.redirect', ['provider' => 'google']) }}">구글 로그인</a>