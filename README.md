# TA20 YouTube

Serveripoolsete tehnoloogiate tunniprojekt. Aluseks on [Kasparsu/ta20youtube](https://github.com/Kasparsu/ta20youtube).

## Ülesanne 1 – video vaatamine

`VideoController::show` avab vaate `videos/show.blade.php`. Oma videote nimekirja View-nupp viib sellele lehele. Leht on avalik ja varasemad `/video/{id}` lingid suunavad samale vaatele.

## Käivitamine

Vaja on PHP 8.2, Composerit ja Node.js-i koos npm-iga. PHP laienditest peavad olemas olema muu hulgas SQLite/PDO SQLite, mbstring ja XML. Projekt kasutab õpetaja Laravel 9 ja Vite 3 põhja. PHP 8.2 jaoks on `composer.lock` failis uuendatud ainult `nette/schema` (1.2.2 → 1.2.5), sest vana versioon lubas PHP-d ainult kuni 8.1-ni.

```sh
composer install
cp .env.example .env
php artisan key:generate
php -r "touch('database/database.sqlite');"
php artisan migrate --seed
npm ci
npm run build
php artisan serve
```

Ava http://127.0.0.1:8000. `.env.example` kasutab juba SQLite'i. Windowsis võib `.env.example` faili `.env` nimega kopeerida käsitsi.

Loo Register-lehel oma konto. Admin → Add Video alt saad lisada oma video; selle View-nupp avab videolehe. Avalehel saab proovida ka õpetaja seederi näidisvideoid. Näidisvideote ja piltide laadimiseks on vaja internetti.

## Kontrollimine

```sh
php artisan test
```

Testid kasutavad eraldi mälus olevat SQLite'i andmebaasi. Need kontrollivad avalikku videolehte, nimekirja linki, varasemat avalikku aadressi, puuduva video 404 vastust ja video lisamise lehte.
