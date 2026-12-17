
# TDream Travel

## Opis projektu

TDream Travel to serwis internetowy biura podróży, który umożliwia przeglądanie ofert wycieczek, poznawanie kierunków turystycznych oraz rezerwowanie wyjazdów.

Projekt został wykonany w ramach praktyk zawodowych.

## Wykorzystane technologie

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- XAMPP
- Visual Studio Code

## Funkcjonalności

### Strona dla użytkowników

- Strona główna.
- Przeglądanie kierunków turystycznych.
- Galeria zdjęć z możliwością powiększania.
- Rejestracja i logowanie użytkowników.
- Panel użytkownika.
- Zmiana własnego hasła.
- Przeglądanie dostępnych wycieczek.
- Formularz rezerwacji z kalkulacją kosztów.

### Panel administratora

- Statystyki projektu.
- Zarządzanie wycieczkami.
- Zarządzanie kierunkami turystycznymi.
- Zarządzanie rezerwacjami.
- Zarządzanie zwykłymi użytkownikami.
- Zmiana haseł użytkowników.
- Publikowanie i ukrywanie wycieczek.
- Ochrona dostępu do panelu administratora.

## Instalacja i uruchomienie

1. Zainstaluj XAMPP.
2. Uruchom Apache oraz MySQL.
3. Umieść folder projektu `tdream-travel` w katalogu `htdocs`.
4. Otwórz phpMyAdmin.
5. Utwórz bazę danych `tdream_travel`.
6. Zaimportuj dostarczony plik SQL.
7. Skopiuj plik config/database.example.php i zmień nazwę kopii na database.php.
8. Sprawdź ustawienia połączenia z bazą danych w pliku config/database.php.
9. Otwórz stronę w przeglądarce:

   http://localhost/tdream-travel/

## Struktura projektu

- `admin/` – panel administratora.
- `config/` – konfiguracja połączenia z bazą danych.
- `css/` – pliki stylów.
- `images/` – zdjęcia i grafiki.
- `js/` – skrypty JavaScript.
- `php/` – obsługa formularzy i operacji PHP.

## Baza danych

Projekt wykorzystuje bazę danych MySQL o nazwie `tdream_travel`.

Baza zawiera tabele dotyczące użytkowników, kierunków turystycznych, wycieczek i rezerwacji.

## Autor

Projekt wykonany w ramach praktyk zawodowych.
