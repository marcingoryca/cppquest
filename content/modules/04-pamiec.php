<?php

declare(strict_types=1);

return [
    'id' => 'pamiec',
    'title' => 'Pamięć i wskaźniki',
    'subtitle' => 'Adresy, sterta i inteligentne wskaźniki',
    'description' => 'Zrozum, gdzie żyją dane, czym różni się stos od sterty i jak bezpiecznie zarządzać pamięcią przez unique_ptr i shared_ptr.',
    'outcome' => 'Będziesz świadomie używać wskaźników, alokować pamięć dynamiczną i wybierać inteligentne wskaźniki zamiast ręcznego delete.',
    'level' => 'Średniozaawansowany',
    'color' => '#a78bfa',
    'icon' => 'cpu',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'wskazniki',
            'title' => 'Wskaźniki',
            'summary' => 'Adres zmiennej, dereferencja i modyfikacja danych przez wskaźnik.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Pobrać adres zmiennej operatorem &',
                'Odwołać się do wartości przez *',
                'Zmienić dane w funkcji przez wskaźnik',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Wskaźnik przechowuje <strong>adres</strong> innego obiektu. Operator <code>&amp;</code> pobiera adres, a <code>*</code> (dereferencja) daje dostęp do wartości pod tym adresem. Wskaźnik może być pusty (<code>nullptr</code>) — i to jest jego główna różnica wobec referencji, która zawsze wskazuje istniejący obiekt.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Adres i dereferencja',
                    'code' => <<<'CPP'
#include <iostream>

int main() {
    int wartosc = 42;
    int* wskaznik = &wartosc;   // adres zmiennej wartosc

    std::cout << *wskaznik << '\n';   // 42

    *wskaznik = 100;                  // zmiana przez wskaźnik
    std::cout << wartosc << '\n';     // 100

    int* pusty = nullptr;
    if (pusty == nullptr) {
        std::cout << "wskaźnik jest pusty\n";
    }
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Typ <code>int*</code> czytamy jako „wskaźnik na int”.',
                        '<code>nullptr</code> to bezpieczny sposób oznaczania braku obiektu — nie używaj <code>NULL</code> ani <code>0</code>.',
                        'Nigdy nie dereferencjonuj pustego wskaźnika — to niezdefiniowane zachowanie i zwykle crash.',
                        'Wskaźnik można przesuwać po tablicy: <code>++wskaznik</code> przechodzi do następnego elementu.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Kiedy wskaźnik, a kiedy referencja?',
                    'html' => 'Jeśli parametr musi istnieć, użyj referencji. Jeśli „brak wartości” jest poprawnym stanem albo pracujesz z tablicą lub pamięcią dynamiczną, wskaźnik będzie naturalny. W nowoczesnym C++ surowe wskaźniki służą głównie do obserwacji, a własność przekazujesz inteligentnym wskaźnikom.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zamień wartości dwóch liczb przez wskaźniki.',
                'instructions' => '<p>Zdefiniuj funkcję:</p><pre class="inline-output">void zamien(int* a, int* b);</pre><p>Wczytaj dwie liczby całkowite, wywołaj funkcję z adresami zmiennych i wypisz:</p><pre class="inline-output">po zamianie: 8 3</pre><p>Dla wejścia <code>3 8</code> wynik to <code>8 3</code>. W funkcji użyj dereferencji, nie <code>std::swap</code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "3 8\n",
                'starterCode' => <<<'CPP'
#include <iostream>

// Zdefiniuj funkcję zamien

int main() {
    int a;
    int b;
    std::cin >> a >> b;

    // Wywołaj zamien(&a, &b)

    std::cout << "po zamianie: " << a << ' ' << b << '\n';
    return 0;
}
CPP,
                'hints' => [
                    'Zapisz wartość tymczasową: <code>int tmp = *a;</code>.',
                    'Następnie <code>*a = *b;</code> i <code>*b = tmp;</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>

void zamien(int* a, int* b) {
    int tmp = *a;
    *a = *b;
    *b = tmp;
}

int main() {
    int a;
    int b;
    std::cin >> a >> b;

    zamien(&a, &b);

    std::cout << "po zamianie: " << a << ' ' << b << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => '3 i 8',
                        'mode' => 'output',
                        'stdin' => "3 8\n",
                        'expect' => 'po zamianie: 8 3',
                    ],
                    [
                        'name' => 'Liczby ujemne',
                        'mode' => 'output',
                        'stdin' => "-5 12\n",
                        'expect' => 'po zamianie: 12 -5',
                    ],
                    [
                        'name' => 'Równe wartości',
                        'mode' => 'output',
                        'stdin' => "4 4\n",
                        'expect' => 'po zamianie: 4 4',
                    ],
                    [
                        'name' => 'Przyjmuje wskaźniki',
                        'mode' => 'source',
                        'pattern' => '~void\s+zamien\s*\(\s*int\s*\*\s*a\s*,\s*int\s*\*\s*b~',
                        'message' => 'Funkcja zamien musi przyjmować dwa wskaźniki int*.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'tablice-dynamiczne',
            'title' => 'Pamięć dynamiczna',
            'summary' => 'new[], delete[] i tablice o rozmiarze znanym w czasie działania.',
            'minutes' => 17,
            'xp' => 35,
            'objectives' => [
                'Alokować tablicę przez new[]',
                'Zwolnić pamięć przez delete[]',
                'Unikać wycieków i podwójnego zwolnienia',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Rozmiar zwykłej tablicy musi być znany w czasie kompilacji. Gdy liczba elementów wynika z danych, alokujesz pamięć na <strong>stercie</strong> operatorem <code>new[]</code>. Każde <code>new[]</code> musi mieć dokładnie jedno odpowiadające <code>delete[]</code> — inaczej program wycieka pamięć.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Tablica dynamiczna',
                    'code' => <<<'CPP'
#include <iostream>

int main() {
    int n;
    std::cin >> n;

    int* dane = new int[n];
    for (int i = 0; i < n; ++i) {
        std::cin >> dane[i];
    }

    int suma = 0;
    for (int i = 0; i < n; ++i) {
        suma += dane[i];
    }
    std::cout << "suma: " << suma << '\n';

    delete[] dane;
    dane = nullptr;
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>new int[n]</code> rezerwuje miejsce na <code>n</code> liczb całkowitych.',
                        '<code>delete[]</code> (z nawiasami kwadratowymi) zwalnia całą tablicę. Mieszanie <code>delete</code> i <code>delete[]</code> to błąd.',
                        'Po zwolnieniu ustaw wskaźnik na <code>nullptr</code> — przypadkowa ponowna dereferencja będzie wtedy łatwiejsza do wykrycia.',
                        'W praktyce zamiast <code>new[]</code> używaj <code>std::vector</code> — sam zarządza pamięcią i rozmiarem.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Wyjątek a wyciek',
                    'html' => 'Jeśli między <code>new[]</code> a <code>delete[]</code> zostanie rzucony wyjątek, pamięć może nigdy nie zostać zwolniona. Właśnie dlatego standardowe kontenery i inteligentne wskaźniki są domyślnym wyborem — zwalniają zasoby w destruktorze.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Policz sumę i maksimum tablicy dynamicznej.',
                'instructions' => '<p>Wczytaj <code>n</code> (1 ≤ n ≤ 1000), a potem <code>n</code> liczb. Zaalokuj tablicę przez <code>new int[n]</code>, wczytaj dane i wypisz:</p><pre class="inline-output">suma: 42
max: 25</pre><p>Na końcu zwolnij pamięć przez <code>delete[]</code>. W zadaniu chodzi o jawną alokację — nie używaj <code>std::vector</code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "3\n10 25 7\n",
                'starterCode' => <<<'CPP'
#include <iostream>

int main() {
    int n;
    std::cin >> n;

    // Zaalokuj tablicę dynamiczną

    // Wczytaj dane, policz sumę i maksimum

    // Zwolnij pamięć

    return 0;
}
CPP,
                'hints' => [
                    'Alokacja: <code>int* dane = new int[n];</code>.',
                    'Po obliczeniach: <code>delete[] dane;</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>

int main() {
    int n;
    std::cin >> n;

    int* dane = new int[n];
    for (int i = 0; i < n; ++i) {
        std::cin >> dane[i];
    }

    int suma = 0;
    int max = dane[0];
    for (int i = 0; i < n; ++i) {
        suma += dane[i];
        if (dane[i] > max) {
            max = dane[i];
        }
    }

    std::cout << "suma: " << suma << '\n';
    std::cout << "max: " << max << '\n';

    delete[] dane;
    dane = nullptr;
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Trzy liczby',
                        'mode' => 'output',
                        'stdin' => "3\n10 25 7\n",
                        'expect' => "suma: 42\nmax: 25",
                    ],
                    [
                        'name' => 'Jedna liczba',
                        'mode' => 'output',
                        'stdin' => "1\n-4\n",
                        'expect' => "suma: -4\nmax: -4",
                    ],
                    [
                        'name' => 'Liczby ujemne',
                        'mode' => 'output',
                        'stdin' => "4\n-8 -2 -11 -5\n",
                        'expect' => "suma: -26\nmax: -2",
                    ],
                    [
                        'name' => 'Alokuje i zwalnia tablicę',
                        'mode' => 'source',
                        'pattern' => '~new\s+int\s*\[\s*n\s*\]~',
                        'message' => 'Zaalokuj tablicę przez new int[n].',
                    ],
                    [
                        'name' => 'Zwalnia pamięć',
                        'mode' => 'source',
                        'pattern' => '~delete\s*\[\s*\]~',
                        'message' => 'Zwolnij tablicę przez delete[].',
                    ],
                ],
            ],
        ],
        [
            'id' => 'unique-ptr',
            'title' => 'std::unique_ptr',
            'summary' => 'Wyłączna własność, przenoszenie i brak wycieków.',
            'minutes' => 17,
            'xp' => 35,
            'objectives' => [
                'Tworzyć unique_ptr zamiast surowego new',
                'Przenosić własność przez std::move',
                'Rozumieć, dlaczego unique_ptr nie da się skopiować',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>std::unique_ptr&lt;T&gt;</code> to inteligentny wskaźnik o <strong>wyłącznej własności</strong>. Gdy wychodzi z zakresu, automatycznie zwalnia obiekt. Nie można go skopiować — tylko przenieść przez <code>std::move</code>. Dzięki temu kompilator pilnuje, aby każde <code>new</code> miało dokładnie jednego właściciela.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Własność i przenoszenie',
                    'code' => <<<'CPP'
#include <iostream>
#include <memory>
#include <string>

int main() {
    std::unique_ptr<std::string> tekst(new std::string("CppQuest"));

    std::cout << *tekst << '\n';

    std::unique_ptr<std::string> inny = std::move(tekst);

    std::cout << (tekst == nullptr ? "pusty" : "zajęty") << '\n';
    std::cout << *inny << '\n';
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Dostęp do obiektu uzyskujesz przez <code>*ptr</code> lub <code>ptr-&gt;pole</code>.',
                        'Po <code>std::move</code> źródło staje się puste (<code>nullptr</code>).',
                        '<code>std::unique_ptr&lt;T&gt;</code> można przekazać do funkcji przez <code>std::move</code>, jeśli funkcja przejmuje własność.',
                        'W C++11 nie ma <code>std::make_unique</code> (dodano je w C++14) — używaj <code>std::unique_ptr&lt;T&gt;(new T(...))</code>.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Domyślny wybór dla polimorfizmu',
                    'html' => '<code>std::vector&lt;std::unique_ptr&lt;Baza&gt;&gt;</code> to standardowy sposób trzymania obiektów pochodnych. Wektor przechowuje wskaźniki, a destruktor każdego <code>unique_ptr</code> wywoła wirtualny destruktor obiektu.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Utwórz unique_ptr, wypisz wartość i przenieś własność.',
                'instructions' => '<p>Wczytaj liczbę całkowitą <code>n</code>. Utwórz <code>std::unique_ptr&lt;int&gt;</code> trzymający <code>n</code> (przez <code>new int(n)</code>). Wypisz:</p><pre class="inline-output">wartosc: 10
podwojona: 20
po przeniesieniu pusty: tak</pre><p>Po wypisaniu wartości i podwojenia przenieś wskaźnik do drugiej zmiennej przez <code>std::move</code>, a następnie sprawdź, czy pierwszy wskaźnik jest pusty.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "5\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <memory>

int main() {
    int n;
    std::cin >> n;

    // Utwórz unique_ptr<int> z wartością n

    // Wypisz wartość i podwojenie

    // Przenieś własność i sprawdź pierwszy wskaźnik

    return 0;
}
CPP,
                'hints' => [
                    'Tworzenie: <code>std::unique_ptr&lt;int&gt; liczba(new int(n));</code>.',
                    'Przenoszenie: <code>std::unique_ptr&lt;int&gt; kopia = std::move(liczba);</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <memory>

int main() {
    int n;
    std::cin >> n;

    std::unique_ptr<int> liczba(new int(n));

    std::cout << "wartosc: " << *liczba << '\n';
    std::cout << "podwojona: " << (*liczba * 2) << '\n';

    std::unique_ptr<int> kopia = std::move(liczba);

    std::cout << "po przeniesieniu pusty: " << (liczba == nullptr ? "tak" : "nie") << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Wartość 5',
                        'mode' => 'output',
                        'stdin' => "5\n",
                        'expect' => "wartosc: 5\npodwojona: 10\npo przeniesieniu pusty: tak",
                    ],
                    [
                        'name' => 'Wartość ujemna',
                        'mode' => 'output',
                        'stdin' => "-7\n",
                        'expect' => "wartosc: -7\npodwojona: -14\npo przeniesieniu pusty: tak",
                    ],
                    [
                        'name' => 'Używa std::unique_ptr',
                        'mode' => 'source',
                        'pattern' => '~std::unique_ptr\s*<\s*int\s*>~',
                        'message' => 'Użyj std::unique_ptr<int>.',
                    ],
                    [
                        'name' => 'Przenosi przez std::move',
                        'mode' => 'source',
                        'pattern' => '~std::move\s*\(\s*liczba\s*\)~',
                        'message' => 'Przenieś własność przez std::move(liczba).',
                    ],
                ],
            ],
        ],
        [
            'id' => 'shared-ptr',
            'title' => 'std::shared_ptr',
            'summary' => 'Wspólna własność i licznik referencji.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Tworzyć shared_ptr przez std::make_shared',
                'Kopiować wskaźnik i obserwować use_count',
                'Rozumieć, kiedy obiekt jest zwalniany',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>std::shared_ptr&lt;T&gt;</code> pozwala wielu właścicielom współdzielić obiekt. Każda kopia zwiększa licznik referencji (<code>use_count</code>), a każdy destruktor go zmniejsza. Obiekt jest zwalniany, gdy licznik spadnie do zera.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Wspólna własność',
                    'code' => <<<'CPP'
#include <iostream>
#include <memory>

struct Licznik {
    int wartosc = 0;
};

int main() {
    std::shared_ptr<Licznik> pierwszy = std::make_shared<Licznik>();
    std::cout << pierwszy.use_count() << '\n';   // 1

    {
        std::shared_ptr<Licznik> drugi = pierwszy;
        pierwszy->wartosc = 7;
        std::cout << drugi.use_count() << '\n';  // 2
        std::cout << drugi->wartosc << '\n';     // 7
    }

    std::cout << pierwszy.use_count() << '\n';   // 1
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::make_shared&lt;T&gt;()</code> tworzy obiekt i wskaźnik w jednej alokacji — jest wydajniejsze niż osobne <code>new</code>.',
                        '<code>use_count()</code> zwraca liczbę właścicieli. To wartość diagnostyczna, nie steruj nią logiką biznesową.',
                        'Kopiowanie <code>shared_ptr</code> jest dozwolone i zwiększa licznik; przenoszenie nie zmienia liczby właścicieli.',
                        'Cykle <code>shared_ptr</code> (A trzyma B, B trzyma A) powodują wyciek — do jednej strony użyj <code>std::weak_ptr</code>.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'unique_ptr czy shared_ptr?',
                    'html' => 'Domyślnie wybieraj <code>unique_ptr</code> — jest lżejszy i jasno mówi, kto jest właścicielem. <code>shared_ptr</code> stosuj tylko wtedy, gdy własność naprawdę jest wspólna (np. obiekt współdzielony przez kilka komponentów).',
                ],
            ],
            'exercise' => [
                'prompt' => 'Sprawdź licznik referencji shared_ptr i współdzieloną wartość.',
                'instructions' => '<p>Zdefiniuj strukturę <code>Licznik</code> z polem <code>int wartosc</code>. Utwórz <code>std::shared_ptr&lt;Licznik&gt;</code> przez <code>std::make_shared</code>. Wypisz:</p><pre class="inline-output">na poczatku: 1
po kopii: 2
wartosc: 10
po usunieciu kopii: 1</pre><p>Ustaw <code>wartosc</code> na wczytaną liczbę, utwórz kopię w osobnym bloku <code>{ }</code> i wypisz licznik referencji przed oraz po zakończeniu bloku.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "10\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <memory>

struct Licznik {
    int wartosc = 0;
};

int main() {
    int n;
    std::cin >> n;

    // Utwórz shared_ptr<Licznik>

    // Wypisz use_count, wartość i ponownie use_count

    return 0;
}
CPP,
                'hints' => [
                    'Tworzenie: <code>std::shared_ptr&lt;Licznik&gt; pierwszy = std::make_shared&lt;Licznik&gt;();</code>.',
                    'Kopię utwórz w nawiasach klamrowych <code>{ std::shared_ptr&lt;Licznik&gt; drugi = pierwszy; ... }</code>, aby zniknęła po bloku.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <memory>

struct Licznik {
    int wartosc = 0;
};

int main() {
    int n;
    std::cin >> n;

    std::shared_ptr<Licznik> pierwszy = std::make_shared<Licznik>();
    std::cout << "na poczatku: " << pierwszy.use_count() << '\n';

    {
        std::shared_ptr<Licznik> drugi = pierwszy;
        pierwszy->wartosc = n;

        std::cout << "po kopii: " << pierwszy.use_count() << '\n';
        std::cout << "wartosc: " << pierwszy->wartosc << '\n';
    }

    std::cout << "po usunieciu kopii: " << pierwszy.use_count() << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Wartość 10',
                        'mode' => 'output',
                        'stdin' => "10\n",
                        'expect' => "na poczatku: 1\npo kopii: 2\nwartosc: 10\npo usunieciu kopii: 1",
                    ],
                    [
                        'name' => 'Wartość 0',
                        'mode' => 'output',
                        'stdin' => "0\n",
                        'expect' => "na poczatku: 1\npo kopii: 2\nwartosc: 0\npo usunieciu kopii: 1",
                    ],
                    [
                        'name' => 'Używa make_shared',
                        'mode' => 'source',
                        'pattern' => '~std::make_shared\s*<\s*Licznik\s*>~',
                        'message' => 'Utwórz obiekt przez std::make_shared<Licznik>().',
                    ],
                ],
            ],
        ],
        [
            'id' => 'const-bezpieczenstwo',
            'title' => 'const i bezpieczeństwo',
            'summary' => 'const referencje, stałe metody i ochrona danych.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Przekazywać duże dane przez const referencję',
                'Oznaczać metody, które nie zmieniają obiektu',
                'Unikać niepotrzebnych kopii',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>const</code> to obietnica, że dana wartość się nie zmieni. W parametrach <code>const std::vector&lt;int&gt;&amp;</code> oznacza: „nie kopiuj i nie modyfikuj”. Kompilator wymusi tę umowę, a czytelnik od razu wie, że funkcja tylko czyta dane.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Bezpieczny dostęp do kolekcji',
                    'code' => <<<'CPP'
#include <iostream>
#include <vector>

double suma(const std::vector<int>& dane) {
    double wynik = 0;
    for (int x : dane) {
        wynik += x;
    }
    return wynik;
}

int main() {
    std::vector<int> liczby{1, 2, 3, 4};

    std::cout << suma(liczby) << '\n';

    const std::vector<int> stale{10, 20};
    std::cout << suma(stale) << '\n';
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>const std::vector&lt;int&gt;&amp;</code> przyjmie zarówno wektor, jak i tymczasową listę wartości.',
                        'Metoda <code>int size() const</code> nie może modyfikować pól obiektu.',
                        '<code>const int*</code> to wskaźnik na stałą wartość; <code>int* const</code> to stały wskaźnik na modyfikowalną wartość.',
                        'Oznaczanie metod jako <code>const</code> pozwala wywoływać je na stałych obiektach.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'const_cast to ostateczność',
                    'html' => 'Rzutowanie <code>const_cast</code> zdejmuje <code>const</code>, ale jeśli obiekt faktycznie jest stały, zapis przez taki wskaźnik jest niezdefiniowanym zachowaniem. Traktuj <code>const</code> poważnie — to kontrakt, nie dekoracja.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Policz średnią i liczbę wartości powyżej średniej bez kopiowania kolekcji.',
                'instructions' => '<p>Zdefiniuj funkcję <code>double srednia(const std::vector&lt;int&gt;&amp; dane)</code>. Wczytaj <code>n</code> oraz <code>n</code> liczb, a następnie wypisz:</p><pre class="inline-output">srednia: 7.50
powyzej: 2</pre><p>Średnia ma dwa miejsca po przecinku. „Powyżej” oznacza wartości <strong>ściśle większe</strong> od średniej. Liczbę policz w <code>main</code> na podstawie wyniku funkcji.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "4\n5 10 6 9\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <iomanip>
#include <vector>

// Zdefiniuj funkcję srednia

int main() {
    int n;
    std::cin >> n;

    std::vector<int> dane(n);
    for (int i = 0; i < n; ++i) {
        std::cin >> dane[i];
    }

    // Wypisz średnią i liczbę wartości powyżej średniej

    return 0;
}
CPP,
                'hints' => [
                    'Funkcja powinna iterować po <code>const std::vector&lt;int&gt;&amp; dane</code> i zwracać <code>double</code>.',
                    'Pamiętaj o <code>static_cast&lt;double&gt;(suma) / dane.size()</code>, aby nie dzielić całkowicie.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <iomanip>
#include <vector>

double srednia(const std::vector<int>& dane) {
    double suma = 0;
    for (int x : dane) {
        suma += x;
    }
    return suma / dane.size();
}

int main() {
    int n;
    std::cin >> n;

    std::vector<int> dane(n);
    for (int i = 0; i < n; ++i) {
        std::cin >> dane[i];
    }

    double sr = srednia(dane);
    int powyzej = 0;
    for (int x : dane) {
        if (x > sr) {
            ++powyzej;
        }
    }

    std::cout << "srednia: " << std::fixed << std::setprecision(2) << sr << '\n';
    std::cout << "powyzej: " << powyzej << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Cztery wartości',
                        'mode' => 'output',
                        'stdin' => "4\n5 10 6 9\n",
                        'expect' => "srednia: 7.50\npowyzej: 2",
                    ],
                    [
                        'name' => 'Wszystkie równe',
                        'mode' => 'output',
                        'stdin' => "3\n4 4 4\n",
                        'expect' => "srednia: 4.00\npowyzej: 0",
                    ],
                    [
                        'name' => 'Jedna wartość',
                        'mode' => 'output',
                        'stdin' => "1\n13\n",
                        'expect' => "srednia: 13.00\npowyzej: 0",
                    ],
                    [
                        'name' => 'Używa const referencji',
                        'mode' => 'source',
                        'pattern' => '~const\s+std::vector\s*<\s*int\s*>\s*&\s*dane~',
                        'message' => 'Funkcja srednia ma przyjmować const std::vector<int>&.',
                    ],
                ],
            ],
        ],
    ],
];
