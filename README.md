# IronHub

IronHub je studentski projekt za kolegij Programiranje web aplikacija. Fitness magazin izrađen je pomoću PHP-a 8, MySQL-a, HTML-a 5, CSS-a 3, mysqli-ja i PHP sessiona.

## Pokretanje u XAMPP-u

1. Kopirajte IronHub mapu u htdocs.
2. Pokrenite Apache i MySQL u XAMPP-u.
3. U phpMyAdminu importajte datoteku ironhub.sql.
4. Otvorite http://localhost/IronHub.
5. Testna administratorska prijava:

   korisničko ime: admin
   lozinka: admin123

## Ovlasti korisnika

- Svaki novoregistrirani korisnik dobiva razina 0.
- Korisnik razine 0 može se prijaviti, čitati članke i lajkati ih.
- Korisnik razine 0 ne vidi unos članaka i ne može spremiti članak ni direktnim zahtjevom.
- Početni administrator iz baza.sql ima razina 1.
- Administrator može dodavati, uređivati, brisati, arhivirati i objavljivati članke.

## Napomene

- Naziv baze je ironhub.
- Slike članaka spremaju se u img mapu.
- Dopušteni formati slika su jpg, jpeg i png.
- Autor: Krešimir Kranjec, JMBAG 1191255350.
