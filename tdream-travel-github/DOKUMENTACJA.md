# DOKUMENTACJA PROJEKTU TDream Travel

## 1. Informacje o projekcie

**Nazwa projektu:** TDream Travel  
**Rodzaj projektu:** Strona internetowa biura podróży

TDream Travel to strona internetowa biura podróży, której głównym celem jest prezentowanie ofert wycieczek oraz umożliwienie użytkownikom przeglądania dostępnych kierunków podróży i dokonywania rezerwacji.

Projekt został wykonany w ramach praktyk zawodowych jako aplikacja internetowa z wykorzystaniem technologii HTML, CSS, JavaScript, PHP oraz MySQL.

## 2. Wykorzystane technologie

Podczas tworzenia projektu wykorzystano następujące technologie i narzędzia:

- **HTML5** – tworzenie struktury stron internetowych.
- **CSS3** – stylizacja elementów oraz dostosowanie wyglądu strony do różnych urządzeń.
- **JavaScript** – obsługa interaktywnych elementów i kalkulatora kosztów podróży.
- **PHP** – obsługa formularzy, rejestracji, logowania i rezerwacji.
- **MySQL** – przechowywanie danych użytkowników, kierunków, wycieczek i rezerwacji.
- **phpMyAdmin** – zarządzanie bazą danych.
- **XAMPP** – lokalne środowisko serwerowe.
- **Visual Studio Code** – edytor kodu wykorzystywany podczas pracy nad projektem.

## 3. Opis strony internetowej

Strona TDream Travel została zaprojektowana w celu prezentowania ofert turystycznych w przejrzysty i wygodny sposób.

Główne elementy strony:

- Strona główna z prezentacją biura podróży i dostępnych kierunków.
- Podstrony poświęcone poszczególnym krajom: Włochom, Hiszpanii i Grecji.
- Sekcja z ofertami wycieczek.
- Galeria zdjęć z możliwością powiększania fotografii.
- Formularz rejestracji i logowania użytkowników.
- Strona konta użytkownika.
- Formularz rezerwacji wycieczek.

## 4. Funkcjonalności dla użytkowników

Zarejestrowani użytkownicy mogą korzystać z następujących funkcji:

- Zakładanie konta i logowanie do systemu.
- Przeglądanie dostępnych wycieczek.
- Wybieranie interesującej oferty.
- Obliczanie całkowitego kosztu podróży na podstawie ceny wycieczki i liczby osób.
- Dokonywanie rezerwacji.
- Przeglądanie informacji związanych z własnym kontem.
- Zmiana hasła do konta.

Rezerwacja wymaga zalogowania się. Po przesłaniu formularza system sprawdza poprawność danych i zapisuje rezerwację w bazie danych.

## 5. Panel administracyjny

Projekt zawiera panel administracyjny umożliwiający zarządzanie zawartością serwisu.

Administrator może:

- Przeglądać informacje i statystyki dotyczące serwisu.
- Zarządzać wycieczkami i kierunkami podróży.
- Dodawać, edytować i usuwać wybrane rekordy.
- Zarządzać rezerwacjami użytkowników.
- Przeglądać listę użytkowników.
- Zarządzać dostępnością ofert poprzez ich publikowanie lub ukrywanie.

Dostęp do funkcji administracyjnych jest ograniczony do konta posiadającego odpowiednie uprawnienia.

## 6. Struktura bazy danych

Projekt wykorzystuje relacyjną bazę danych MySQL o nazwie `tdream_travel`.

Baza danych zawiera cztery główne tabele:

**users** – przechowuje informacje o użytkownikach systemu.

**destinations** – zawiera informacje o krajach i kierunkach podróży.

**tours** – przechowuje oferty wycieczek, w tym ich nazwy, ceny, czas trwania i opisy.

**reservations** – przechowuje informacje o rezerwacjach użytkowników.

Tabele są połączone za pomocą kluczy obcych. Dzięki temu rezerwacje są powiązane z odpowiednimi użytkownikami i wycieczkami, a oferty wycieczek z kierunkami podróży.

W bazie danych utworzono również widok SQL `widok_wycieczek`, który łączy informacje o wycieczkach i krajach.

## 7. Połączenie z bazą danych

Aplikacja łączy się z bazą danych MySQL za pomocą PHP i biblioteki PDO.

Połączenie jest skonfigurowane w pliku `config/database.php`.

Do wykonywania zapytań wykorzystywane są przygotowane instrukcje SQL. Pozwala to bezpieczniej przekazywać dane z formularzy do bazy danych.

## 8. Bezpieczeństwo aplikacji

Podczas tworzenia projektu zastosowano podstawowe rozwiązania zwiększające bezpieczeństwo:

- Walidacja danych przesyłanych przez formularze.
- Weryfikacja danych po stronie PHP.
- Przechowywanie haseł w postaci skrótów zamiast zwykłego tekstu.
- Wykorzystanie sesji PHP do obsługi zalogowanych użytkowników.
- Ograniczenie dostępu do wybranych funkcji dla niezalogowanych użytkowników.
- Kontrola uprawnień administratora.
- Wykorzystanie przygotowanych zapytań PDO.

## 9. Uruchomienie projektu

Aby uruchomić projekt lokalnie, należy:

1. Zainstalować środowisko XAMPP.
2. Uruchomić moduły Apache i MySQL.
3. Umieścić folder projektu w katalogu `htdocs`.
4. Otworzyć phpMyAdmin i utworzyć bazę danych `tdream_travel`.
5. Zaimportować plik `tdream_travel.sql`.
6. Skopiować plik `config/database.example.php` i zmienić jego nazwę na `database.php`.
7. Sprawdzić ustawienia połączenia z bazą danych.
8. Otworzyć stronę w przeglądarce pod adresem:

`http://localhost/tdream-travel/`

## 10. Podsumowanie

Projekt TDream Travel pozwolił na praktyczne wykorzystanie wiedzy z zakresu tworzenia stron internetowych i aplikacji internetowych.

Podczas realizacji projektu wykorzystano technologie frontendowe i backendowe, utworzono relacyjną bazę danych oraz wdrożono funkcje rejestracji, logowania, rezerwacji i zarządzania ofertami.

Projekt stanowi przykład prostej aplikacji internetowej biura podróży, łączącej prezentację ofert turystycznych z obsługą użytkowników i rezerwacji.