<?php

declare(strict_types=1);

return [
    'id' => 'wyjatki',
    'title' => 'Wyjątki, RAII i pliki',
    'subtitle' => 'Obsługa błędów i zasoby',
    'description' => 'Rzucaj i przechwytuj wyjątki, projektuj klasy RAII oraz zapisuj i odczytuj dane z plików.',
    'outcome' => 'Napisesz kod odporny na błędy, który zwalnia zasoby także wtedy, gdy coś pójdzie nie tak.',
    'level' => 'Zaawansowany',
    'color' => '#f87171',
    'icon' => 'shield',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'wyjatki-podstawy',
            'title' => 'Wyjątki',
            'summary' => 'throw, try i catch — błędy bez przerywania programu.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Rzucać wyjątek przy błędnym warunku',
                'Przechwytywać wyjątek i wypisywać komunikat',
                'Rozumieć, dlaczego wyjątki są lepsze od kodów błędu',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Wyjątek przerywa normalny przepływ sterowania i szuka najbliższego pasującego <code>catch</code>. Dzięki temu funkcja może zgłosić błąd, którego nie potrafi naprawić, a warstwa wyżej decyduje, co zrobić. Nie trzeba sprawdzać kodu zwrotnego po każdym wywołaniu.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Dzielenie z kontrolą błędu',
                    'code' => <<<'CPP'
#include <iostream>
#include <stdexcept>

double podziel(double a, double b) {
    if (b == 0.0) {
        throw std::runtime_error("dzielenie przez zero");
    }
    return a / b;
}

int main() {
    try {
        std::cout << podziel(10, 2) << '\n';
        std::cout << podziel(5, 0) << '\n';   // tutaj leci wyjątek
        std::cout << "ten tekst się nie wypisze\n";
    } catch (const std::exception& e) {
        std::cout << "blad: " << e.what() << '\n';
    }
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>throw</code> natychmiast opuszcza funkcję — kod po nim się nie wykona.',
                        '<code>catch (const std::exception&amp; e)</code> przechwytuje wszystkie standardowe wyjątki przez referencję.',
                        '<code>e.what()</code> zwraca opis błędu.',
                        'Wyjątku nie należy używać do zwykłego sterowania pętlą — od tego są warunki.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Nie łap wszystkiego bez powodu',
                    'html' => '<code>catch (...)</code> przechwytuje dosłownie wszystko, także błędy programisty i brak pamięci. Łap konkretne typy, które potrafisz obsłużyć, i pozwól reszcie propagować się wyżej.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Obsłuż dzielenie przez zero wyjątkiem.',
                'instructions' => '<p>Napisz funkcję <code>double podziel(double a, double b)</code>, która rzuca <code>std::runtime_error</code> z komunikatem <code>dzielenie przez zero</code>, gdy <code>b == 0</code>. Wczytaj dwie liczby i wypisz wynik z dwoma miejscami po przecinku albo komunikat błędu:</p><pre class="inline-output">wynik: 3.50</pre><p>Dla dzielenia przez zero:</p><pre class="inline-output">blad: dzielenie przez zero</pre>',
                'filename' => 'main.cpp',
                'inputExample' => "7 2\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <iomanip>
#include <stdexcept>

// Zdefiniuj funkcję podziel

int main() {
    double a;
    double b;
    std::cin >> a >> b;

    try {
        // Wywołaj podziel i wypisz wynik
    } catch (const std::exception& e) {
        std::cout << "blad: " << e.what() << '\n';
    }

    return 0;
}
CPP,
                'hints' => [
                    'W funkcji: <code>if (b == 0.0) throw std::runtime_error("dzielenie przez zero");</code>.',
                    'W <code>try</code> wypisz <code>"wynik: " &lt;&lt; std::fixed &lt;&lt; std::setprecision(2) &lt;&lt; podziel(a, b)</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <iomanip>
#include <stdexcept>

double podziel(double a, double b) {
    if (b == 0.0) {
        throw std::runtime_error("dzielenie przez zero");
    }
    return a / b;
}

int main() {
    double a;
    double b;
    std::cin >> a >> b;

    try {
        std::cout << "wynik: " << std::fixed << std::setprecision(2)
                  << podziel(a, b) << '\n';
    } catch (const std::exception& e) {
        std::cout << "blad: " << e.what() << '\n';
    }

    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => '7 przez 2',
                        'mode' => 'output',
                        'stdin' => "7 2\n",
                        'expect' => 'wynik: 3.50',
                    ],
                    [
                        'name' => 'Dzielenie przez zero',
                        'mode' => 'output',
                        'stdin' => "5 0\n",
                        'expect' => 'blad: dzielenie przez zero',
                    ],
                    [
                        'name' => 'Wynik ujemny',
                        'mode' => 'output',
                        'stdin' => "-9 4\n",
                        'expect' => 'wynik: -2.25',
                    ],
                    [
                        'name' => 'Rzuca wyjątek',
                        'mode' => 'source',
                        'pattern' => '~throw\s+std::runtime_error~',
                        'message' => 'Użyj throw std::runtime_error przy dzieleniu przez zero.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'raii',
            'title' => 'RAII i zwalnianie zasobów',
            'summary' => 'Destruktor jako gwarancja sprzątania — także przy wyjątku.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Wiązać zasób z czasem życia obiektu',
                'Obserwować kolejność konstruktorów i destruktorów',
                'Rozumieć, dlaczego RAII działa podczas odwracania stosu',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'RAII (<em>Resource Acquisition Is Initialization</em>) to najważniejszy idiom C++: zasób zdobywasz w konstruktorze, a zwalniasz w destruktorze. Gdy obiekt wychodzi z zakresu — normalnie lub przez wyjątek — destruktor wykonuje się automatycznie. Nie ma „zapomnianego” <code>close</code> ani <code>delete</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Zasób, który sam się sprząta',
                    'code' => <<<'CPP'
#include <iostream>
#include <stdexcept>

class Zasob {
public:
    Zasob() : id_(++licznik_) {
        std::cout << "otwarto: " << id_ << '\n';
    }

    ~Zasob() {
        std::cout << "zamknieto: " << id_ << '\n';
    }

private:
    int id_;
    static int licznik_;
};

int Zasob::licznik_ = 0;

void praca(bool blad) {
    Zasob pierwszy;
    Zasob drugi;
    if (blad) {
        throw std::runtime_error("awaria");
    }
    std::cout << "praca zakonczona\n";
}

int main() {
    try {
        praca(true);
    } catch (const std::exception&) {
        std::cout << "przechwycono blad\n";
    }
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Destruktory wykonują się w odwrotnej kolejności do konstruktorów.',
                        'Podczas wyjątku kompilator „rozwija stos” i wywołuje destruktory lokalnych obiektów.',
                        'Dlatego <code>std::unique_ptr</code> i <code>std::lock_guard</code> nie wymagają ręcznego zwalniania.',
                        'Klasa RAII nie powinna rzucać wyjątków w destruktorze — to prowadzi do natychmiastowego zakończenia programu.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Zasób to nie tylko pamięć',
                    'html' => 'RAII obejmuje pliki, gniazda, blokady mutexów, uchwyty systemowe i połączenia do bazy. Każdy zasób, który trzeba zwolnić, zasługuje na małą klasę opakowującą z destruktorem.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Pokaż, że destruktory działają także podczas wyjątku.',
                'instructions' => '<p>Zdefiniuj klasę <code>Zasob</code>, która w konstruktorze wypisuje <code>utworzono: ID</code>, a w destruktorze <code>zwolniono: ID</code> (ID od 1, wspólny licznik statyczny). Funkcja <code>przetworz(int n)</code> tworzy dwa zasoby, a dla <code>n &lt; 0</code> rzuca <code>std::runtime_error</code>; w przeciwnym razie wypisuje <code>przetworzono: n</code>. W <code>main</code> przechwyć wyjątek i wypisz <code>blad</code>.</p><p>Dla <code>n = 5</code> oczekiwany jest wynik:</p><pre class="inline-output">utworzono: 1
utworzono: 2
przetworzono: 5
zwolniono: 2
zwolniono: 1</pre><p>Dla <code>n = -1</code> zamiast <code>przetworzono</code> pojawi się <code>blad</code>, ale oba destruktory nadal muszą się wykonać.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "5\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <stdexcept>

class Zasob {
public:
    Zasob() {
        // Wypisz utworzenie
    }

    ~Zasob() {
        // Wypisz zwolnienie
    }

private:
    static int licznik_;
};

int Zasob::licznik_ = 0;

void przetworz(int n) {
    Zasob pierwszy;
    Zasob drugi;

    if (n < 0) {
        throw std::runtime_error("ujemna wartosc");
    }

    std::cout << "przetworzono: " << n << '\n';
}

int main() {
    int n;
    std::cin >> n;

    try {
        przetworz(n);
    } catch (const std::exception&) {
        std::cout << "blad\n";
    }

    return 0;
}
CPP,
                'hints' => [
                    'Dodaj pole <code>int id_</code> i inicjalizuj je w konstruktorze: <code>id_(++licznik_)</code>.',
                    'W destruktorze wypisz <code>"zwolniono: " &lt;&lt; id_</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <stdexcept>

class Zasob {
public:
    Zasob() : id_(++licznik_) {
        std::cout << "utworzono: " << id_ << '\n';
    }

    ~Zasob() {
        std::cout << "zwolniono: " << id_ << '\n';
    }

private:
    int id_;
    static int licznik_;
};

int Zasob::licznik_ = 0;

void przetworz(int n) {
    Zasob pierwszy;
    Zasob drugi;

    if (n < 0) {
        throw std::runtime_error("ujemna wartosc");
    }

    std::cout << "przetworzono: " << n << '\n';
}

int main() {
    int n;
    std::cin >> n;

    try {
        przetworz(n);
    } catch (const std::exception&) {
        std::cout << "blad\n";
    }

    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Poprawne przetworzenie',
                        'mode' => 'output',
                        'stdin' => "5\n",
                        'expect' => "utworzono: 1\nutworzono: 2\nprzetworzono: 5\nzwolniono: 2\nzwolniono: 1",
                    ],
                    [
                        'name' => 'Wyjątek zwalnia zasoby',
                        'mode' => 'output',
                        'stdin' => "-1\n",
                        'expect' => "utworzono: 1\nutworzono: 2\nzwolniono: 2\nzwolniono: 1\nblad",
                    ],
                    [
                        'name' => 'Zero jest poprawne',
                        'mode' => 'output',
                        'stdin' => "0\n",
                        'expect' => "utworzono: 1\nutworzono: 2\nprzetworzono: 0\nzwolniono: 2\nzwolniono: 1",
                    ],
                    [
                        'name' => 'Ma destruktor',
                        'mode' => 'source',
                        'pattern' => '~Zasob\s*\(\s*\)\s*\{~',
                        'message' => 'Zdefiniuj destruktor ~Zasob().',
                    ],
                ],
            ],
        ],
        [
            'id' => 'pliki',
            'title' => 'Pliki',
            'summary' => 'ofstream, ifstream i trwałe przechowywanie danych.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Zapisywać dane do pliku przez std::ofstream',
                'Odczytywać dane przez std::ifstream',
                'Sprawdzać, czy plik otworzył się poprawnie',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>std::ofstream</code> służy do zapisu, a <code>std::ifstream</code> do odczytu. Oba zachowują się jak strumienie: używają <code>&lt;&lt;</code> i <code>&gt;&gt;</code>. Po zakończeniu pracy strumień zamyka się automatycznie w destruktorze — kolejny przykład RAII.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Zapis i odczyt',
                    'code' => <<<'CPP'
#include <fstream>
#include <iostream>

int main() {
    {
        std::ofstream plik("dane.txt");
        plik << 10 << '\n' << 20 << '\n' << 30 << '\n';
    }

    std::ifstream plik("dane.txt");
    if (!plik) {
        std::cerr << "nie mozna otworzyc pliku\n";
        return 1;
    }

    int suma = 0;
    int wartosc;
    while (plik >> wartosc) {
        suma += wartosc;
    }

    std::cout << "suma: " << suma << '\n';
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Konstruktor <code>std::ofstream("nazwa")</code> otwiera plik do zapisu i obcina jego zawartość.',
                        'Sprawdzaj strumień warunkiem <code>if (!plik)</code> — plik może nie istnieć lub brakować uprawnień.',
                        '<code>plik.close()</code> wywoła się automatycznie; jawne zamknięcie bywa przydatne przed ponownym otwarciem.',
                        'Dane liczbowe zapisuj z separatorem (spacja lub nowa linia), aby odczyt jednoznacznie je rozdzielił.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Ścieżka względna',
                    'html' => 'Ścieżka względna jest liczona od katalogu roboczego procesu. Na platformie program działa w osobnym katalogu tymczasowym, więc plik <code>dane.txt</code> powstanie właśnie tam i nie wpłynie na pliki projektu.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zapisz liczby do pliku, odczytaj je i policz sumę.',
                'instructions' => '<p>Wczytaj <code>n</code> oraz <code>n</code> liczb całkowitych. Zapisz je do pliku <code>liczby.txt</code> (po jednej w wierszu), a następnie otwórz plik do odczytu i policz sumę. Wypisz:</p><pre class="inline-output">zapisano: 3
suma: 42</pre>',
                'filename' => 'main.cpp',
                'inputExample' => "3\n10 25 7\n",
                'starterCode' => <<<'CPP'
#include <fstream>
#include <iostream>

int main() {
    int n;
    std::cin >> n;

    // Zapisz liczby do pliku liczby.txt

    // Odczytaj plik i policz sumę

    return 0;
}
CPP,
                'hints' => [
                    'Zapis: <code>std::ofstream zapis("liczby.txt");</code>, potem <code>zapis &lt;&lt; wartosc &lt;&lt; \'\\n\';</code>.',
                    'Odczyt: <code>std::ifstream odczyt("liczby.txt");</code> i pętla <code>while (odczyt &gt;&gt; wartosc)</code>.',
                ],
                'solution' => <<<'CPP'
#include <fstream>
#include <iostream>

int main() {
    int n;
    std::cin >> n;

    {
        std::ofstream zapis("liczby.txt");
        for (int i = 0; i < n; ++i) {
            int wartosc;
            std::cin >> wartosc;
            zapis << wartosc << '\n';
        }
    }

    std::ifstream odczyt("liczby.txt");
    if (!odczyt) {
        std::cout << "blad: nie mozna otworzyc pliku\n";
        return 1;
    }

    int suma = 0;
    int wartosc;
    while (odczyt >> wartosc) {
        suma += wartosc;
    }

    std::cout << "zapisano: " << n << '\n';
    std::cout << "suma: " << suma << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Trzy liczby',
                        'mode' => 'output',
                        'stdin' => "3\n10 25 7\n",
                        'expect' => "zapisano: 3\nsuma: 42",
                    ],
                    [
                        'name' => 'Jedna liczba',
                        'mode' => 'output',
                        'stdin' => "1\n-6\n",
                        'expect' => "zapisano: 1\nsuma: -6",
                    ],
                    [
                        'name' => 'Pięć liczb',
                        'mode' => 'output',
                        'stdin' => "5\n1 2 3 4 5\n",
                        'expect' => "zapisano: 5\nsuma: 15",
                    ],
                    [
                        'name' => 'Używa ofstream i ifstream',
                        'mode' => 'source',
                        'pattern' => '~std::ofstream[\s\S]*?std::ifstream~',
                        'message' => 'Zapisz dane przez std::ofstream i odczytaj przez std::ifstream.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'wlasne-wyjatki',
            'title' => 'Własne wyjątki',
            'summary' => 'Klasa wyjątku, walidacja i czytelne komunikaty.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Definiować własny typ wyjątku',
                'Dziedziczyć po std::runtime_error',
                'Przechwytywać konkretny typ zamiast wszystkiego',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Własny wyjątek nazywa problem i pozwala przechwycić dokładnie ten rodzaj błędu. Najprościej dziedziczyć po <code>std::runtime_error</code> — dostajesz konstruktor z komunikatem i <code>what()</code>. Taki typ można złapać osobno, nie zakłócając obsługi innych błędów.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Wyjątek dziedzinowy',
                    'code' => <<<'CPP'
#include <iostream>
#include <stdexcept>
#include <string>

class BladWieku : public std::runtime_error {
public:
    explicit BladWieku(const std::string& opis)
        : std::runtime_error(opis) {}
};

int sprawdzWiek(int wiek) {
    if (wiek < 0 || wiek > 130) {
        throw BladWieku("wiek poza zakresem");
    }
    return wiek;
}

int main() {
    try {
        std::cout << sprawdzWiek(200) << '\n';
    } catch (const BladWieku& e) {
        std::cout << "blad wieku: " << e.what() << '\n';
    }
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>explicit</code> zapobiega przypadkowej konwersji łańcucha na wyjątek.',
                        'Dziedziczenie po <code>std::runtime_error</code> daje zgodność z <code>catch (const std::exception&amp;)</code>.',
                        '<code>catch (const BladWieku&amp;)</code> złapie tylko ten typ — inne wyjątki polecą dalej.',
                        'Nazwa wyjątku powinna opisywać problem, a nie miejsce, w którym powstał.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Wyjątek a kod błędu',
                    'html' => 'Wyjątki świetnie nadają się do sytuacji wyjątkowych: brak pliku, niepoprawne dane, naruszenie niezmiennika. Jeśli błąd jest częścią normalnego przepływu (np. koniec danych), zwróć <code>bool</code> lub użyj <code>std::optional</code> w nowszych standardach.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zdefiniuj wyjątek BladWieku i zwaliduj dane.',
                'instructions' => '<p>Zdefiniuj klasę <code>BladWieku</code> dziedziczącą po <code>std::runtime_error</code>. Funkcja <code>sprawdz(int wiek)</code> rzuca ten wyjątek z komunikatem <code>wiek poza zakresem</code>, gdy wiek jest ujemny lub większy niż 130. Wczytaj wiek i wypisz:</p><pre class="inline-output">wiek: 25</pre><p>lub:</p><pre class="inline-output">blad: wiek poza zakresem</pre>',
                'filename' => 'main.cpp',
                'inputExample' => "25\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <stdexcept>
#include <string>

// Uzupełnij klasę BladWieku

class BladWieku : public std::runtime_error {
public:
    explicit BladWieku(const std::string& opis)
        : std::runtime_error(opis) {}
};

int sprawdz(int wiek) {
    // Zgłoś błąd dla niepoprawnego wieku
    return wiek;
}

int main() {
    int wiek;
    std::cin >> wiek;

    try {
        std::cout << "wiek: " << sprawdz(wiek) << '\n';
    } catch (const BladWieku& e) {
        std::cout << "blad: " << e.what() << '\n';
    }

    return 0;
}
CPP,
                'hints' => [
                    'Klasa: <code>class BladWieku : public std::runtime_error { public: explicit BladWieku(const std::string& opis) : std::runtime_error(opis) {} };</code>.',
                    'W funkcji: <code>if (wiek &lt; 0 || wiek &gt; 130) throw BladWieku("wiek poza zakresem");</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <stdexcept>
#include <string>

class BladWieku : public std::runtime_error {
public:
    explicit BladWieku(const std::string& opis)
        : std::runtime_error(opis) {}
};

int sprawdz(int wiek) {
    if (wiek < 0 || wiek > 130) {
        throw BladWieku("wiek poza zakresem");
    }
    return wiek;
}

int main() {
    int wiek;
    std::cin >> wiek;

    try {
        std::cout << "wiek: " << sprawdz(wiek) << '\n';
    } catch (const BladWieku& e) {
        std::cout << "blad: " << e.what() << '\n';
    }

    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Poprawny wiek',
                        'mode' => 'output',
                        'stdin' => "25\n",
                        'expect' => 'wiek: 25',
                    ],
                    [
                        'name' => 'Wiek ujemny',
                        'mode' => 'output',
                        'stdin' => "-1\n",
                        'expect' => 'blad: wiek poza zakresem',
                    ],
                    [
                        'name' => 'Wiek ponad 130',
                        'mode' => 'output',
                        'stdin' => "200\n",
                        'expect' => 'blad: wiek poza zakresem',
                    ],
                    [
                        'name' => 'Dziedziczy po runtime_error',
                        'mode' => 'source',
                        'pattern' => '~class\s+BladWieku\s*:\s*public\s+std::runtime_error~',
                        'message' => 'BladWieku ma dziedziczyć po std::runtime_error.',
                    ],
                ],
            ],
        ],
    ],
];
