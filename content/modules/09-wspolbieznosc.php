<?php

declare(strict_types=1);

return [
    'id' => 'wspolbieznosc',
    'title' => 'Współbieżność',
    'subtitle' => 'Wątki, mutexy i operacje asynchroniczne',
    'description' => 'Uruchamiaj wiele wątków, chroń wspólne dane i korzystaj z przyszłych wyników przez std::future.',
    'outcome' => 'Napiszesz bezpieczny kod równoległy i rozpoznasz wyścigi danych.',
    'level' => 'Zaawansowany',
    'color' => '#34d399',
    'icon' => 'cpu',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'watki',
            'title' => 'std::thread',
            'summary' => 'Tworzenie wątków, lambda i oczekiwanie przez join.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Uruchomić funkcję w osobnym wątku',
                'Przekazać dane do wątku przez lambdę z przechwyceniem',
                'Zagwarantować zakończenie wątków przez join',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Wątek to niezależny strumień wykonania w obrębie procesu. <code>std::thread</code> przyjmuje funkcję lub lambdę i startuje ją natychmiast. Program główny musi poczekać na zakończenie wątków przez <code>join()</code> — inaczej destruktor wątku zakończy proces.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Dwa wątki, dwa wyniki',
                    'code' => <<<'CPP'
#include <iostream>
#include <thread>
#include <vector>

int main() {
    std::vector<int> dane{2, 3, 4};
    std::vector<int> wyniki(dane.size(), 0);

    std::vector<std::thread> watki;
    for (std::size_t i = 0; i < dane.size(); ++i) {
        watki.emplace_back([&dane, &wyniki, i]() {
            wyniki[i] = dane[i] * 10;
        });
    }

    for (auto& watek : watki) {
        watek.join();
    }

    for (int wartosc : wyniki) {
        std::cout << wartosc << ' ';
    }
    std::cout << '\n';
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Lambda przechwytuje <code>i</code> przez wartość — każdy wątek dostaje własny indeks.',
                        '<code>&amp;dane</code> i <code>&amp;wyniki</code> przekazujemy przez referencję, aby wątki pisały do wspólnych kolekcji.',
                        'Każdy wątek zapisuje do innego indeksu — nie ma wyścigu o te same dane.',
                        '<code>join()</code> blokuje, dopóki wątek nie zakończy pracy.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Zawsze joinuj albo odłączaj',
                    'html' => 'Jeśli obiekt <code>std::thread</code> zostanie zniszczony bez <code>join()</code> lub <code>detach()</code>, program wywoła <code>std::terminate</code>. W praktyce prawie zawsze chcesz <code>join</code> — detach utrudnia kontrolę nad czasem życia danych.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Podwoj liczby równolegle, po jednym wątku na liczbę.',
                'instructions' => '<p>Wczytaj <code>n</code> oraz <code>n</code> liczb całkowitych. Dla każdej liczby uruchom osobny <code>std::thread</code>, który podwaja wartość w wektorze. Po <code>join</code> wszystkich wątków wypisz:</p><pre class="inline-output">podwojone: 2 4 6
suma: 12</pre><p>Dla wejścia <code>1 2 3</code>. Każdy wątek powinien modyfikować inny element wektora.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "3\n1 2 3\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <thread>
#include <vector>

int main() {
    int n;
    std::cin >> n;

    std::vector<int> dane(n);
    for (int i = 0; i < n; ++i) {
        std::cin >> dane[i];
    }

    std::vector<std::thread> watki;
    // Uruchom po jednym wątku na element

    // Poczekaj na wszystkie wątki

    std::cout << "podwojone:";
    int suma = 0;
    for (int wartosc : dane) {
        std::cout << ' ' << wartosc;
        suma += wartosc;
    }
    std::cout << '\n';
    std::cout << "suma: " << suma << '\n';
    return 0;
}
CPP,
                'hints' => [
                    'W pętli: <code>watki.emplace_back([&dane, i]() { dane[i] *= 2; });</code>.',
                    'Po pętli: <code>for (auto&amp; watek : watki) watek.join();</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <thread>
#include <vector>

int main() {
    int n;
    std::cin >> n;

    std::vector<int> dane(n);
    for (int i = 0; i < n; ++i) {
        std::cin >> dane[i];
    }

    std::vector<std::thread> watki;
    for (int i = 0; i < n; ++i) {
        watki.emplace_back([&dane, i]() {
            dane[i] *= 2;
        });
    }

    for (auto& watek : watki) {
        watek.join();
    }

    std::cout << "podwojone:";
    int suma = 0;
    for (int wartosc : dane) {
        std::cout << ' ' << wartosc;
        suma += wartosc;
    }
    std::cout << '\n';
    std::cout << "suma: " << suma << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Trzy liczby',
                        'mode' => 'output',
                        'stdin' => "3\n1 2 3\n",
                        'expect' => "podwojone: 2 4 6\nsuma: 12",
                    ],
                    [
                        'name' => 'Jedna liczba',
                        'mode' => 'output',
                        'stdin' => "1\n7\n",
                        'expect' => "podwojone: 14\nsuma: 14",
                    ],
                    [
                        'name' => 'Liczby ujemne',
                        'mode' => 'output',
                        'stdin' => "3\n-2 0 5\n",
                        'expect' => "podwojone: -4 0 10\nsuma: 6",
                    ],
                    [
                        'name' => 'Używa std::thread',
                        'mode' => 'source',
                        'pattern' => '~std::thread~',
                        'message' => 'Uruchom wątki przez std::thread.',
                    ],
                    [
                        'name' => 'Joinuje wątki',
                        'mode' => 'source',
                        'pattern' => '~\.join\s*\(\s*\)~',
                        'message' => 'Poczekaj na wątki przez join().',
                    ],
                ],
            ],
        ],
        [
            'id' => 'mutex',
            'title' => 'Mutex i wyścigi',
            'summary' => 'Ochrona wspólnego licznika przez std::mutex.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Rozpoznać wyścig danych (data race)',
                'Chronić sekcję krytyczną przez std::lock_guard',
                'Rozumieć, dlaczego wynik bez mutexa jest nieprzewidywalny',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Gdy dwa wątki modyfikują tę samą zmienną bez synchronizacji, mamy <strong>wyścig danych</strong> — wynik jest niezdefiniowany. <code>std::mutex</code> pozwala wejść do sekcji krytycznej tylko jednemu wątkowi naraz. <code>std::lock_guard</code> blokuje w konstruktorze i zwalnia w destruktorze, więc wyjątek nie zostawi mutexa zablokowanego.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Bezpieczny licznik',
                    'code' => <<<'CPP'
#include <iostream>
#include <mutex>
#include <thread>
#include <vector>

int main() {
    int licznik = 0;
    std::mutex blokada;

    std::vector<std::thread> watki;
    for (int i = 0; i < 4; ++i) {
        watki.emplace_back([&licznik, &blokada]() {
            for (int j = 0; j < 1000; ++j) {
                std::lock_guard<std::mutex> straznik(blokada);
                ++licznik;
            }
        });
    }

    for (auto& watek : watki) {
        watek.join();
    }

    std::cout << licznik << '\n';   // 4000
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::lock_guard</code> to klasa RAII — nie da się zapomnieć o odblokowaniu.',
                        'Zakres blokady ogranicz do minimum; trzymanie mutexa podczas I/O zabija równoległość.',
                        'Zakleszczenie (deadlock) powstaje, gdy wątki czekają na siebie nawzajem — ustal stałą kolejność blokad.',
                        'Bez mutexa inkrementacja <code>++licznik</code> nie jest atomowa: odczyt, dodanie i zapis mogą się przeplatać.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Atomics dla prostych liczników',
                    'html' => 'Dla pojedynczej zmiennej <code>std::atomic&lt;int&gt;</code> jest lżejszy niż mutex. Mutex jest potrzebny, gdy chronisz kilka zmiennych lub niepodzielną operację na strukturze.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Policz inkrementacje z użyciem mutexa.',
                'instructions' => '<p>Uruchom 4 wątki. Każdy wykonuje 1000 inkrementacji wspólnego licznika <code>int</code>, chronionych przez <code>std::mutex</code> i <code>std::lock_guard</code>. Po <code>join</code> wypisz:</p><pre class="inline-output">licznik: 4000</pre><p>Liczba wątków i inkrementacji jest stała — nie wczytuj danych.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "(brak wejścia)\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <mutex>
#include <thread>
#include <vector>

int main() {
    int licznik = 0;
    std::mutex blokada;

    std::vector<std::thread> watki;
    for (int i = 0; i < 4; ++i) {
        watki.emplace_back([&licznik, &blokada]() {
            for (int j = 0; j < 1000; ++j) {
                // Zwiększ licznik bezpiecznie
            }
        });
    }

    for (auto& watek : watki) {
        watek.join();
    }

    std::cout << "licznik: " << licznik << '\n';
    return 0;
}
CPP,
                'hints' => [
                    'Wewnątrz pętli utwórz <code>std::lock_guard&lt;std::mutex&gt; straznik(blokada);</code>.',
                    'Dopiero potem wykonaj <code>++licznik;</code> — blokada obejmuje tylko tę operację.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <mutex>
#include <thread>
#include <vector>

int main() {
    int licznik = 0;
    std::mutex blokada;

    std::vector<std::thread> watki;
    for (int i = 0; i < 4; ++i) {
        watki.emplace_back([&licznik, &blokada]() {
            for (int j = 0; j < 1000; ++j) {
                std::lock_guard<std::mutex> straznik(blokada);
                ++licznik;
            }
        });
    }

    for (auto& watek : watki) {
        watek.join();
    }

    std::cout << "licznik: " << licznik << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Licznik wynosi 4000',
                        'mode' => 'output',
                        'stdin' => '',
                        'expect' => 'licznik: 4000',
                    ],
                    [
                        'name' => 'Używa mutexa',
                        'mode' => 'source',
                        'pattern' => '~std::mutex~',
                        'message' => 'Zadeklaruj std::mutex do ochrony licznika.',
                    ],
                    [
                        'name' => 'Używa lock_guard',
                        'mode' => 'source',
                        'pattern' => '~std::lock_guard\s*<\s*std::mutex\s*>~',
                        'message' => 'Chroń sekcję krytyczną przez std::lock_guard<std::mutex>.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'async-future',
            'title' => 'std::async i future',
            'summary' => 'Asynchroniczne obliczenia i odbiór wyniku.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Uruchomić zadanie przez std::async',
                'Odebrać wynik przez std::future::get',
                'Zrozumieć, że get() czeka na zakończenie zadania',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>std::async</code> uruchamia funkcję asynchronicznie i zwraca <code>std::future&lt;T&gt;</code> — obietnicę przyszłej wartości. Wywołanie <code>get()</code> czeka na wynik i zwraca go (lub ponownie rzuca wyjątek z zadania). To wygodniejszy sposób niż ręczne zarządzanie wątkami, gdy potrzebujesz tylko wyniku.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Asynchroniczna suma',
                    'code' => <<<'CPP'
#include <future>
#include <iostream>

long long sumaDo(int n) {
    long long suma = 0;
    for (int i = 1; i <= n; ++i) {
        suma += i;
    }
    return suma;
}

int main() {
    std::future<long long> wynik = std::async(std::launch::async, sumaDo, 100);

    // Tutaj można wykonać inną pracę.

    std::cout << "suma: " << wynik.get() << '\n';   // 5050
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::launch::async</code> wymusza uruchomienie w osobnym wątku.',
                        '<code>get()</code> można wywołać tylko raz — future przenosi wynik.',
                        'Wyjątek rzucony w zadaniu zostanie ponownie rzucony w <code>get()</code>.',
                        'Destruktor future czeka na zakończenie zadania, jeśli nie odebrano wyniku.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'async to nie automatyczna równoległość',
                    'html' => '<code>std::async</code> uruchamia jedno zadanie. Aby uzyskać równoległość, uruchom kilka future i odbierz wyniki później. Uważaj na zbyt wiele wątków — pula wątków lub ograniczenie współbieżności bywa lepsze.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Policz silnię asynchronicznie.',
                'instructions' => '<p>Wczytaj <code>n</code> (0 ≤ n ≤ 12). Uruchom obliczenie silni przez <code>std::async(std::launch::async, ...)</code> i wypisz wynik odebrany z future:</p><pre class="inline-output">silnia: 120</pre><p>Obliczenie umieść w lambdzie lub osobnej funkcji.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "5\n",
                'starterCode' => <<<'CPP'
#include <future>
#include <iostream>

int main() {
    int n;
    std::cin >> n;

    // Uruchom obliczenie asynchronicznie

    long long wynik = 0;   // odbierz wynik z future

    std::cout << "silnia: " << wynik << '\n';
    return 0;
}
CPP,
                'hints' => [
                    'Lambdę przekaż razem z argumentem: <code>std::async(std::launch::async, [n]() { ... })</code>.',
                    'Wynik odbierz przez <code>future.get()</code>.',
                ],
                'solution' => <<<'CPP'
#include <future>
#include <iostream>

int main() {
    int n;
    std::cin >> n;

    std::future<long long> future = std::async(std::launch::async, [n]() {
        long long wynik = 1;
        for (int i = 2; i <= n; ++i) {
            wynik *= i;
        }
        return wynik;
    });

    long long wynik = future.get();

    std::cout << "silnia: " << wynik << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Silnia 5',
                        'mode' => 'output',
                        'stdin' => "5\n",
                        'expect' => 'silnia: 120',
                    ],
                    [
                        'name' => 'Silnia 0',
                        'mode' => 'output',
                        'stdin' => "0\n",
                        'expect' => 'silnia: 1',
                    ],
                    [
                        'name' => 'Silnia 12',
                        'mode' => 'output',
                        'stdin' => "12\n",
                        'expect' => 'silnia: 479001600',
                    ],
                    [
                        'name' => 'Używa std::async',
                        'mode' => 'source',
                        'pattern' => '~std::async\s*\(\s*std::launch::async~',
                        'message' => 'Uruchom zadanie przez std::async(std::launch::async, ...).',
                    ],
                ],
            ],
        ],
        [
            'id' => 'atomic',
            'title' => 'Operacje atomowe',
            'summary' => 'std::atomic i bezpieczne liczniki bez mutexa.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Deklarować std::atomic<int>',
                'Wykonywać inkrementację atomową',
                'Porównać koszt atomika i mutexa',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>std::atomic&lt;T&gt;</code> gwarantuje, że operacja na zmiennej wykona się niepodzielnie. Dla pojedynczego licznika to lżejsze rozwiązanie niż mutex: brak blokady, sprzętowa instrukcja atomowa. Atomiki nie zastępują jednak mutexa, gdy trzeba chronić kilka powiązanych zmiennych jednocześnie.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Atomowy licznik',
                    'code' => <<<'CPP'
#include <atomic>
#include <iostream>
#include <thread>
#include <vector>

int main() {
    std::atomic<int> licznik(0);

    std::vector<std::thread> watki;
    for (int i = 0; i < 4; ++i) {
        watki.emplace_back([&licznik]() {
            for (int j = 0; j < 1000; ++j) {
                ++licznik;   // atomowa inkrementacja
            }
        });
    }

    for (auto& watek : watki) {
        watek.join();
    }

    std::cout << "licznik: " << licznik.load() << '\n';   // 4000
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>++licznik</code> na atomicu jest odpowiednikiem <code>fetch_add(1)</code>.',
                        '<code>load()</code> odczytuje wartość atomowo; <code>store(x)</code> zapisuje.',
                        '<code>std::atomic</code> nie da się skopiować ani przenieść.',
                        'Dla typów większych niż typ sprzętowy atomowość może wymagać blokady wewnętrznej.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Atomik to nie cała synchronizacja',
                    'html' => 'Dwa atomiki aktualizowane osobno nie tworzą spójnej pary. Jeśli niezmiennik obejmuje kilka wartości, nadal potrzebujesz mutexa lub transakcji. Atomowość dotyczy pojedynczej operacji, nie całego stanu.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zwiększ licznik atomowy w czterech wątkach.',
                'instructions' => '<p>Użyj <code>std::atomic&lt;int&gt;</code> jako licznika. Uruchom 4 wątki, z których każdy wykonuje 1000 inkrementacji. Po <code>join</code> wypisz:</p><pre class="inline-output">licznik: 4000</pre><p>Nie używaj mutexa — w tym zadaniu chodzi o operacje atomowe.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "(brak wejścia)\n",
                'starterCode' => <<<'CPP'
#include <atomic>
#include <iostream>
#include <thread>
#include <vector>

int main() {
    std::atomic<int> licznik(0);

    std::vector<std::thread> watki;
    for (int i = 0; i < 4; ++i) {
        watki.emplace_back([&licznik]() {
            for (int j = 0; j < 1000; ++j) {
                // Zwiększ licznik atomowo
            }
        });
    }

    for (auto& watek : watki) {
        watek.join();
    }

    std::cout << "licznik: " << licznik.load() << '\n';
    return 0;
}
CPP,
                'hints' => [
                    'Wystarczy <code>++licznik;</code> — operator jest atomowy.',
                    'Do wypisania użyj <code>licznik.load()</code>.',
                ],
                'solution' => <<<'CPP'
#include <atomic>
#include <iostream>
#include <thread>
#include <vector>

int main() {
    std::atomic<int> licznik(0);

    std::vector<std::thread> watki;
    for (int i = 0; i < 4; ++i) {
        watki.emplace_back([&licznik]() {
            for (int j = 0; j < 1000; ++j) {
                ++licznik;
            }
        });
    }

    for (auto& watek : watki) {
        watek.join();
    }

    std::cout << "licznik: " << licznik.load() << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Licznik wynosi 4000',
                        'mode' => 'output',
                        'stdin' => '',
                        'expect' => 'licznik: 4000',
                    ],
                    [
                        'name' => 'Używa std::atomic',
                        'mode' => 'source',
                        'pattern' => '~std::atomic\s*<\s*int\s*>~',
                        'message' => 'Zadeklaruj licznik jako std::atomic<int>.',
                    ],
                    [
                        'name' => 'Nie używa mutexa',
                        'mode' => 'source',
                        'pattern' => '~^(?!.*std::mutex).*$~s',
                        'message' => 'W tym zadaniu nie używaj std::mutex.',
                    ],
                ],
            ],
        ],
    ],
];
