# Dita 8 — Kush je dhe çfarë mund të ndryshosh?

## Synimi

Të regjistrosh përdorues, të përdorësh session për kyçje dhe të kontrollosh pronësinë e ideve.
Rezultati: të gjithë lexojnë idetë; vetëm pronari mund ta ndryshojë ose ta fshijë idenë e vet.

## Para se të fillosh

Rikujto [ditën 7](../dita7/README.md). Kodi në këtë folder është zgjidhja e përfunduar e ditës 8.
Për ta hapur checkpoint-in: `composer run setup`, pastaj `php artisan serve`, brenda këtij folderi.

## 1. Dy pyetje të ndryshme

**Autentikimi:** kush je? **Autorizimi:** a të lejohet ky veprim?
`auth` ndalon mysafirin, ndërsa `Gate` kontrollon nëse përdoruesi është pronari.
Vetëm fshehja e butonit nuk e mbron endpoint-in.

Për këtë njësi nis `dita8` si projekt më vete. Databaza e re përfshin `user_id` të detyrueshëm.
Në një projekt real që vazhdon nga dita 7, përdor migration ndryshimi dhe cakto pronar për idetë
që ekzistojnë përpara se kolona të bëhet e detyrueshme.

## 2. Regjistrimi

`AuthController::register()` validon emrin, emailin unik dhe fjalëkalimin e konfirmuar.
`password_confirmation` duhet të përputhet; minimumi është 12 karaktere.
`User` ka cast `'password' => 'hashed'`, kështu ruan hash, jo tekstin origjinal.
Pas krijimit `Auth::login($user)` e kyç dhe session rigjenerohet.
Mos e shfaq fjalëkalimin ose hash-in në view apo API.

## 3. Kyçja dhe dalja

```php
if (Auth::attempt($credentials)) {
    $request->session()->regenerate();
    return redirect()->intended(route('home'));
}
```

Laravel e krahason fjalëkalimin me hash-in. `intended` kthen përdoruesin te faqja që provoi të hapte.
Tentimet e pasuksesshme japin mesazh të përgjithshëm për emailin ose fjalëkalimin.
Routes POST të kyçjes dhe regjistrimit kanë `throttle:5,1`: deri në pesë kërkesa në minutë
sipas çelësit të kufizuesit. Në klasë, një IP e përbashkët mund ta ndajë këtë kufi.

Në dalje përdorim `Auth::logout()`, `session()->invalidate()` dhe `regenerateToken()`.
Dalja është POST me CSRF, jo link GET.

Ky është implementim mësimor për ta parë rrjedhën. Për një produkt publik, starter kits
zyrtare ofrojnë rrjedha më të plota si rikthimi i fjalëkalimit dhe verifikimi i emailit.

## 4. Pronari caktohet në server

Në `IdeaController::store()`:

```php
$data = $this->validated($request);
$data['user_id'] = $request->user()->id;
Idea::create($data);
```

Nuk marrim `user_id` nga forma. Përdoruesi nuk duhet të zgjedhë pronarin duke ndryshuar inputin.
Në `AppServiceProvider`:

```php
Gate::define('manage', fn (User $user, Idea $idea) => $user->id === $idea->user_id);
```

Para `edit`, `update` dhe `destroy` thirret `Gate::authorize('manage', $idea)`.
Nëse përdoruesi nuk është pronari, përgjigjja është `403`.
Në Blade `@can('manage', $idea)` shfaq butonat vetëm kur lejohet.

## 5. Provoje me dy identitete

Regjistro Artën në shfletuesin normal dhe Benin në incognito.
Arta krijon ide; Beni mund ta lexojë por nuk duhet ta ndryshojë.
Në dritaren e Benit provo direkt `/ideas/ID/edit`: duhet të marrësh 403.
Dil nga llogaria dhe provo `/ideas/create`: duhet të ridrejtohesh te `/login`.

Seeder ofron edhe përdoruesin demo të shënuar në udhëzuesin kryesor.
Të gjithë që hyjnë me atë llogari ndajnë të njëjtin identitet dhe të njëjtat të drejta.

## Punë e pavarur

1. Regjistro dy përdorues dhe bëje provën e pronësisë.
2. Provo email të përsëritur dhe konfirmim të gabuar të fjalëkalimit.
3. Provo ndryshim të një ideje të huaj duke shkruar URL direkt.
4. Dil dhe kontrollo që krijimi kërkon kyçje përsëri.

**Sfidë:** Shto relacionin `user()` te Idea dhe shfaq emrin publik të autorit në kartë,
duke e ngarkuar me `with(['category', 'user'])`.

## Kontrolli i kuptimit

- A mundet mysafiri të krijojë ide?
- A mundet një përdorues ta ndryshojë idenë e dikujt tjetër me URL direkte?
- Ku caktohet `user_id`?

Përgjigje: middleware ndalon mysafirin; Gate ndalon përdoruesin pa leje; pronari
caktohet nga session në server. CSRF, autentikimi dhe autorizimi zgjidhin probleme të ndryshme.

[Kthehu te programi i plotë](../README.md) · [Dita 9](../dita9/README.md)
