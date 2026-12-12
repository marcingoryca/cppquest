<?php

declare(strict_types=1);

return [
    'id' => 'obiekty',
    'title' => 'Programowanie obiektowe',
    'subtitle' => 'Klasy, konstruktory i operatory',
    'description' => 'Modeluj pojęcia klasami: chroń stan, pisz konstruktory, przeciążaj operatory i kontroluj kopiowanie obiektów.',
    'outcome' => 'Zaprojektujesz klasę z niezmiennikiem, bezpiecznym interfejsem i poprawnym zarządzaniem zasobami.',
    'level' => 'Średniozaawansowany',
    'color' => '#f472b6',
    'icon' => 'box',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'klasy-konstruktory',
            'title' => 'Klasy i konstruktory',
            'summary' => 'Pola prywatne, konstruktor i metody const.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Definiować klasę z polami prywatnymi',
                'Inicjalizować stan w konstruktorze',
                'Pisać metody const obliczające pochodne właściwości',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Klasa łączy dane i operacje. Domyślnie jej składowe są <strong>prywatne</strong> — dostępne tylko z wnętrza. Konstruktor ustala poprawny stan początkowy, a metody publiczne tworzą kontrolowany interfejs. Metody oznaczone <code>const</code> nie zmieniają obiektu, więc można je wywoływać także na stałych instancjach.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Klasa Prostokat',
                    'code' => <<<'CPP'
#include <iostream>

class Prostokat {
public:
    Prostokat(double szerokosc, double wysokosc)
        : szerokosc_(szerokosc), wysokosc_(wysokosc) {}

    double pole() const {
        return szerokosc_ * wysokosc_;
    }

    double obwod() const {
        return 2 * (szerokosc_ + wysokosc_);
    }

private:
    double szerokosc_;
    double wysokosc_;
};

int main() {
    Prostokat p(3.0, 4.0);
    std::cout << p.pole() << '\n';    // 12
    std::cout << p.obwod() << '\n';   // 14
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Lista inicjalizacyjna <code>: szerokosc_(szerokosc)</code> inicjalizuje pola przed wejściem do ciała konstruktora.',
                        'Podkreślnik na końcu nazwy (<code>szerokosc_</code>) to konwencja oznaczania pól prywatnych.',
                        'Metoda <code>const</code> nie może modyfikować pól — kompilator tego pilnuje.',
                        'Pola prywatne są niedostępne z <code>main</code>: <code>p.szerokosc_</code> się nie skompiluje.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Konstruktor to gwarancja',
                    'html' => 'Dobry konstruktor nie pozwala powstać obiektowi w błędnym stanie. Jeśli szerokość musi być dodatnia, sprawdź to w konstruktorze i rzuć wyjątek (albo zastosuj wartość domyślną) — nie zostawiaj walidacji „na później”.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj klasę Prostokat z polem i obwodem.',
                'instructions' => '<p>Zdefiniuj klasę <code>Prostokat</code> z prywatnymi polami <code>double szerokosc_</code> i <code>double wysokosc_</code>, konstruktorem przyjmującym wymiary oraz metodami <code>const</code>: <code>pole()</code> i <code>obwod()</code>. Wczytaj dwie liczby i wypisz:</p><pre class="inline-output">pole: 12.00
obwod: 14.00</pre><p>Wyniki podaj z dwoma miejscami po przecinku.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "3 4\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <iomanip>

class Prostokat {
public:
    Prostokat(double szerokosc, double wysokosc) {
        // Zapisz wymiary
    }

    double pole() const {
        return 0.0;
    }

    double obwod() const {
        return 0.0;
    }

private:
    double szerokosc_;
    double wysokosc_;
};

int main() {
    double a;
    double b;
    std::cin >> a >> b;

    Prostokat p(a, b);

    // Wypisz pole i obwód

    return 0;
}
CPP,
                'hints' => [
                    'W konstruktorze przypisz <code>szerokosc_ = szerokosc;</code> i <code>wysokosc_ = wysokosc;</code> (albo użyj listy inicjalizacyjnej).',
                    'Pole to <code>szerokosc_ * wysokosc_</code>, obwód <code>2 * (szerokosc_ + wysokosc_)</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <iomanip>

class Prostokat {
public:
    Prostokat(double szerokosc, double wysokosc)
        : szerokosc_(szerokosc), wysokosc_(wysokosc) {}

    double pole() const {
        return szerokosc_ * wysokosc_;
    }

    double obwod() const {
        return 2 * (szerokosc_ + wysokosc_);
    }

private:
    double szerokosc_;
    double wysokosc_;
};

int main() {
    double a;
    double b;
    std::cin >> a >> b;

    Prostokat p(a, b);

    std::cout << std::fixed << std::setprecision(2);
    std::cout << "pole: " << p.pole() << '\n';
    std::cout << "obwod: " << p.obwod() << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => '3 × 4',
                        'mode' => 'output',
                        'stdin' => "3 4\n",
                        'expect' => "pole: 12.00\nobwod: 14.00",
                    ],
                    [
                        'name' => '2.5 × 2',
                        'mode' => 'output',
                        'stdin' => "2.5 2\n",
                        'expect' => "pole: 5.00\nobwod: 9.00",
                    ],
                    [
                        'name' => 'Metody są const',
                        'mode' => 'source',
                        'pattern' => '~double\s+pole\s*\(\s*\)\s*const~',
                        'message' => 'Metoda pole() musi być oznaczona jako const.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'hermetyzacja',
            'title' => 'Hermetyzacja i niezmienniki',
            'summary' => 'Prywatny stan, walidacja operacji i spójność obiektu.',
            'minutes' => 17,
            'xp' => 35,
            'objectives' => [
                'Ukrywać stan za prywatnymi polami',
                'Egzekwować reguły biznesowe w metodach',
                'Odrzucać niepoprawne operacje bez psucia obiektu',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Hermetyzacja to nie tylko prywatne pola. Chodzi o to, aby <strong>każda publiczna operacja</strong> pozostawiała obiekt w poprawnym stanie. Konto bankowe nie może mieć ujemnego salda, jeśli taki jest niezmiennik klasy — metoda <code>wyplac</code> musi odmówić, zamiast po cichu łamać regułę.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Konto z walidacją',
                    'code' => <<<'CPP'
#include <iostream>

class Konto {
public:
    explicit Konto(double saldo = 0.0) : saldo_(saldo) {}

    bool wplac(double kwota) {
        if (kwota <= 0) return false;
        saldo_ += kwota;
        return true;
    }

    bool wyplac(double kwota) {
        if (kwota <= 0 || kwota > saldo_) return false;
        saldo_ -= kwota;
        return true;
    }

    double saldo() const { return saldo_; }

private:
    double saldo_;
};

int main() {
    Konto konto;
    konto.wplac(100);
    konto.wyplac(30);
    std::cout << konto.saldo() << '\n';   // 70
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>explicit</code> blokuje przypadkową konwersję liczby na konto.',
                        'Metody zwracają <code>bool</code> — informują, czy operacja się powiodła.',
                        'Getter <code>saldo()</code> jest <code>const</code> i nie pozwala na bezpośredni zapis pola.',
                        'Niezmiennik „saldo ≥ 0” jest sprawdzany w jednym miejscu, a nie w każdym wywołaniu.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Getter to nie zaproszenie do modyfikacji',
                    'html' => 'Zwracanie <code>double</code> przez wartość jest bezpieczne. Gdyby metoda zwracała referencję do pola, użytkownik mógłby je zmienić z pominięciem walidacji. Zwracaj kopie lub <code>const&amp;</code> — nigdy modyfikowalnej referencji do wnętrza.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zaimplementuj konto z wpłatami i wypłatami.',
                'instructions' => '<p>Zdefiniuj klasę <code>Konto</code> z prywatnym saldem, konstruktorem i metodami <code>wplac(double)</code> oraz <code>wyplac(double)</code>. Obie operacje przyjmują tylko kwoty dodatnie; wypłata większa niż saldo ma zostać odrzucona. Wczytaj <code>n</code> operacji w formacie:</p><pre class="inline-output">w 100
y 30
y 500
w 20</pre><p><code>w</code> oznacza wpłatę, <code>y</code> wypłatę. Na końcu wypisz:</p><pre class="inline-output">saldo: 90.00
odrzucone: 1</pre><p>Liczbę odrzuconych operacji zliczaj na podstawie wartości zwracanych przez metody.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "4\nw 100\ny 30\ny 500\nw 20\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <iomanip>

class Konto {
public:
    explicit Konto(double saldo = 0.0) : saldo_(saldo) {}

    bool wplac(double kwota) {
        // Sprawdź kwotę i zwiększ saldo
        return false;
    }

    bool wyplac(double kwota) {
        // Sprawdź kwotę i dostępne saldo
        return false;
    }

    double saldo() const { return saldo_; }

private:
    double saldo_;
};

int main() {
    int n;
    std::cin >> n;

    Konto konto;
    int odrzucone = 0;

    for (int i = 0; i < n; ++i) {
        char typ;
        double kwota;
        std::cin >> typ >> kwota;

        bool ok = false;
        if (typ == 'w') {
            ok = konto.wplac(kwota);
        } else {
            ok = konto.wyplac(kwota);
        }
        if (!ok) {
            ++odrzucone;
        }
    }

    std::cout << std::fixed << std::setprecision(2);
    std::cout << "saldo: " << konto.saldo() << '\n';
    std::cout << "odrzucone: " << odrzucone << '\n';
    return 0;
}
CPP,
                'hints' => [
                    'W <code>wplac</code> odrzuć <code>kwota &lt;= 0</code>, w przeciwnym razie dodaj kwotę i zwróć <code>true</code>.',
                    'W <code>wyplac</code> odrzuć <code>kwota &lt;= 0 || kwota &gt; saldo_</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <iomanip>

class Konto {
public:
    explicit Konto(double saldo = 0.0) : saldo_(saldo) {}

    bool wplac(double kwota) {
        if (kwota <= 0) {
            return false;
        }
        saldo_ += kwota;
        return true;
    }

    bool wyplac(double kwota) {
        if (kwota <= 0 || kwota > saldo_) {
            return false;
        }
        saldo_ -= kwota;
        return true;
    }

    double saldo() const { return saldo_; }

private:
    double saldo_;
};

int main() {
    int n;
    std::cin >> n;

    Konto konto;
    int odrzucone = 0;

    for (int i = 0; i < n; ++i) {
        char typ;
        double kwota;
        std::cin >> typ >> kwota;

        bool ok = false;
        if (typ == 'w') {
            ok = konto.wplac(kwota);
        } else {
            ok = konto.wyplac(kwota);
        }
        if (!ok) {
            ++odrzucone;
        }
    }

    std::cout << std::fixed << std::setprecision(2);
    std::cout << "saldo: " << konto.saldo() << '\n';
    std::cout << "odrzucone: " << odrzucone << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Wpłata i odrzucona wypłata',
                        'mode' => 'output',
                        'stdin' => "4\nw 100\ny 30\ny 500\nw 20\n",
                        'expect' => "saldo: 90.00\nodrzucone: 1",
                    ],
                    [
                        'name' => 'Same udane operacje',
                        'mode' => 'output',
                        'stdin' => "3\nw 50\nw 25\ny 75\n",
                        'expect' => "saldo: 0.00\nodrzucone: 0",
                    ],
                    [
                        'name' => 'Kwota ujemna i zero',
                        'mode' => 'output',
                        'stdin' => "3\nw -10\ny 0\nw 5\n",
                        'expect' => "saldo: 5.00\nodrzucone: 2",
                    ],
                    [
                        'name' => 'Ma prywatne saldo',
                        'mode' => 'source',
                        'pattern' => '~private\s*:\s*[\s\S]*?double\s+saldo_~',
                        'message' => 'Pole saldo_ musi być prywatne.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'przeciazenie-operatorow',
            'title' => 'Przeciążanie operatorów',
            'summary' => 'operator+, operator== i operator<< dla własnego typu.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Definiować operator arytmetyczny dla struktury',
                'Porównywać obiekty własnym operatorem ==',
                'Wypisywać obiekt przez przeciążony operator <<',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Operator to funkcja o specjalnej nazwie. Zamiast <code>dodaj(a, b)</code> możesz napisać <code>a + b</code>, jeśli zdefiniujesz <code>operator+</code>. Dla typów algebraicznych (punkt, wektor, macierz) przeciążenia sprawiają, że kod czyta się jak matematyka.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Punkt: +, == i <<',
                    'code' => <<<'CPP'
#include <iostream>

struct Punkt {
    int x;
    int y;
};

Punkt operator+(const Punkt& a, const Punkt& b) {
    return Punkt{a.x + b.x, a.y + b.y};
}

bool operator==(const Punkt& a, const Punkt& b) {
    return a.x == b.x && a.y == b.y;
}

std::ostream& operator<<(std::ostream& out, const Punkt& p) {
    return out << '(' << p.x << ", " << p.y << ')';
}

int main() {
    Punkt a{1, 2};
    Punkt b{3, 4};

    std::cout << a + b << '\n';   // (4, 6)
    std::cout << (a == b ? "tak" : "nie") << '\n';
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Operatory binarne przyjmują dwa argumenty; dla symetrii często są wolnymi funkcjami.',
                        '<code>std::ostream&amp;</code> zwracany przez referencję pozwala łączyć wypisania w łańcuch.',
                        'Parametry <code>const&amp;</code> unikają kopii i nie pozwalają zmodyfikować operandów.',
                        'Nie przeciążaj operatorów w sposób sprzeczny z intuicją — <code>+</code> powinien dodawać, a nie usuwać.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Kiedy operator, a kiedy metoda?',
                    'html' => 'Jeśli operacja dotyczy dwóch równorzędnych obiektów, wybierz wolną funkcję (<code>operator+</code>). Jeśli modyfikuje obiekt po lewej stronie (<code>+=</code>), naturalna będzie metoda. Operatory porównania i strumieniowe najlepiej definiować jako wolne funkcje.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Dodaj dwa punkty i porównaj je, używając przeciążonych operatorów.',
                'instructions' => '<p>Zdefiniuj strukturę <code>Punkt</code> z polami <code>int x</code> i <code>int y</code> oraz operatory:</p><ul><li><code>Punkt operator+(const Punkt&amp;, const Punkt&amp;)</code>,</li><li><code>bool operator==(const Punkt&amp;, const Punkt&amp;)</code>,</li><li><code>std::ostream&amp; operator&lt;&lt;(std::ostream&amp;, const Punkt&amp;)</code> wypisujący format <code>(x, y)</code>.</li></ul><p>Wczytaj współrzędne dwóch punktów i wypisz:</p><pre class="inline-output">suma: (4, 6)
rowne: nie</pre>',
                'filename' => 'main.cpp',
                'inputExample' => "1 2 3 4\n",
                'starterCode' => <<<'CPP'
#include <iostream>

struct Punkt {
    int x;
    int y;
};

// Zdefiniuj operator+, operator== i operator<<

int main() {
    Punkt a;
    Punkt b;
    std::cin >> a.x >> a.y >> b.x >> b.y;

    // Wypisz sumę i informację o równości

    return 0;
}
CPP,
                'hints' => [
                    'Suma to <code>Punkt{a.x + b.x, a.y + b.y}</code>.',
                    'Wypisanie: <code>out &lt;&lt; \'(\' &lt;&lt; p.x &lt;&lt; ", " &lt;&lt; p.y &lt;&lt; \')\'</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>

struct Punkt {
    int x;
    int y;
};

Punkt operator+(const Punkt& a, const Punkt& b) {
    return Punkt{a.x + b.x, a.y + b.y};
}

bool operator==(const Punkt& a, const Punkt& b) {
    return a.x == b.x && a.y == b.y;
}

std::ostream& operator<<(std::ostream& out, const Punkt& p) {
    return out << '(' << p.x << ", " << p.y << ')';
}

int main() {
    Punkt a;
    Punkt b;
    std::cin >> a.x >> a.y >> b.x >> b.y;

    std::cout << "suma: " << a + b << '\n';
    std::cout << "rowne: " << (a == b ? "tak" : "nie") << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Różne punkty',
                        'mode' => 'output',
                        'stdin' => "1 2 3 4\n",
                        'expect' => "suma: (4, 6)\nrowne: nie",
                    ],
                    [
                        'name' => 'Identyczne punkty',
                        'mode' => 'output',
                        'stdin' => "2 -1 2 -1\n",
                        'expect' => "suma: (4, -2)\nrowne: tak",
                    ],
                    [
                        'name' => 'Używa operator+',
                        'mode' => 'source',
                        'pattern' => '~Punkt\s+operator\s*\+~',
                        'message' => 'Zdefiniuj operator+ dla Punkt.',
                    ],
                    [
                        'name' => 'Przeciąża operator<<',
                        'mode' => 'source',
                        'pattern' => '~operator\s*<<\s*\(\s*std::ostream~',
                        'message' => 'Zdefiniuj operator<< dla std::ostream.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'skladowe-statyczne',
            'title' => 'Składowe statyczne',
            'summary' => 'Wspólny stan klasy i licznik utworzonych obiektów.',
            'minutes' => 15,
            'xp' => 35,
            'objectives' => [
                'Deklarować statyczne pole klasy',
                'Definiować statyczne pole poza klasą',
                'Używać statycznej metody do odczytu wspólnego stanu',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Składowa <code>static</code> należy do całej klasy, nie do pojedynczego obiektu. Wszystkie instancje widzą tę samą wartość. To dobre miejsce na licznik identyfikatorów, konfigurację lub cache. Pole statyczne trzeba zdefiniować poza klasą — w C++11 nie ma jeszcze <code>inline</code> dla zmiennych.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Licznik instancji',
                    'code' => <<<'CPP'
#include <iostream>

class Obiekt {
public:
    Obiekt() : id_(++licznik_) {}
    int id() const { return id_; }
    static int utworzone() { return licznik_; }

private:
    int id_;
    static int licznik_;
};

int Obiekt::licznik_ = 0;

int main() {
    Obiekt a;
    Obiekt b;
    Obiekt c;

    std::cout << a.id() << b.id() << c.id() << '\n';   // 123
    std::cout << Obiekt::utworzone() << '\n';          // 3
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>static int licznik_;</code> w klasie to tylko deklaracja.',
                        '<code>int Obiekt::licznik_ = 0;</code> poza klasą to definicja i inicjalizacja.',
                        'Metoda statyczna nie ma dostępu do <code>this</code> — może czytać tylko składowe statyczne.',
                        'Pole <code>id_</code> jest zwykłe: każdy obiekt ma własny numer.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Kolejność inicjalizacji',
                    'html' => 'Statyczne pola różnych jednostek kompilacji inicjalizują się w nieokreślonej kolejności. Nie zakładaj, że obiekt globalny jednego pliku zobaczy już gotowy obiekt z innego pliku. W dużych projektach unikaj globalnego stanu lub użyj funkcji zwracającej statyczną lokalną wartość.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Nadaj obiektom kolejne identyfikatory i policz je.',
                'instructions' => '<p>Zdefiniuj klasę <code>Element</code> z prywatnym polem <code>int id_</code> i statycznym licznikiem. Konstruktor nadaje kolejny numer (od 1). Dodaj metody <code>id() const</code> oraz statyczną <code>utworzone()</code>. Wczytaj <code>n</code> i utwórz <code>n</code> obiektów w wektorze. Wypisz ich identyfikatory w jednej linii oraz liczbę utworzonych obiektów:</p><pre class="inline-output">identyfikatory: 1 2 3
utworzone: 3</pre>',
                'filename' => 'main.cpp',
                'inputExample' => "3\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <vector>

class Element {
public:
    Element() : id_(0) {}

    int id() const { return id_; }

    static int utworzone() { return licznik_; }

private:
    int id_;
    static int licznik_;
};

int Element::licznik_ = 0;

int main() {
    int n;
    std::cin >> n;

    // Utwórz n elementów i wypisz identyfikatory

    return 0;
}
CPP,
                'hints' => [
                    'W konstruktorze użyj <code>id_(++licznik_)</code>.',
                    'Pętla: <code>std::vector&lt;Element&gt; elementy(n);</code> tworzy od razu <code>n</code> obiektów.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <vector>

class Element {
public:
    Element() : id_(++licznik_) {}

    int id() const { return id_; }

    static int utworzone() { return licznik_; }

private:
    int id_;
    static int licznik_;
};

int Element::licznik_ = 0;

int main() {
    int n;
    std::cin >> n;

    std::vector<Element> elementy(n);

    std::cout << "identyfikatory:";
    for (const Element& element : elementy) {
        std::cout << ' ' << element.id();
    }
    std::cout << '\n';
    std::cout << "utworzone: " << Element::utworzone() << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Trzy elementy',
                        'mode' => 'output',
                        'stdin' => "3\n",
                        'expect' => "identyfikatory: 1 2 3\nutworzone: 3",
                    ],
                    [
                        'name' => 'Jeden element',
                        'mode' => 'output',
                        'stdin' => "1\n",
                        'expect' => "identyfikatory: 1\nutworzone: 1",
                    ],
                    [
                        'name' => 'Pięć elementów',
                        'mode' => 'output',
                        'stdin' => "5\n",
                        'expect' => "identyfikatory: 1 2 3 4 5\nutworzone: 5",
                    ],
                    [
                        'name' => 'Definiuje pole statyczne',
                        'mode' => 'source',
                        'pattern' => '~int\s+Element::licznik_\s*=\s*0~',
                        'message' => 'Zdefiniuj statyczne pole poza klasą: int Element::licznik_ = 0;',
                    ],
                ],
            ],
        ],
        [
            'id' => 'kopiowanie',
            'title' => 'Konstruktor kopiujący',
            'summary' => 'Głęboka kopia, destruktor i zasada trzech.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Pisać konstruktor kopiujący dla zasobu dynamicznego',
                'Zwalniać zasób w destruktorze',
                'Rozumieć różnicę między kopią płytką a głęboką',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Domyślna kopia kopiuje pola. Jeśli polem jest wskaźnik do pamięci dynamicznej, dwa obiekty będą wskazywać ten sam bufor — a destruktory zwolnią go dwukrotnie. Rozwiązaniem jest <strong>konstruktor kopiujący</strong>, który alokuje własny bufor i przepisuje dane.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Głęboka kopia',
                    'code' => <<<'CPP'
#include <iostream>

class Bufor {
public:
    explicit Bufor(int rozmiar)
        : rozmiar_(rozmiar), dane_(new int[rozmiar]) {}

    Bufor(const Bufor& inny)
        : rozmiar_(inny.rozmiar_), dane_(new int[inny.rozmiar_]) {
        for (int i = 0; i < rozmiar_; ++i) {
            dane_[i] = inny.dane_[i];
        }
    }

    ~Bufor() {
        delete[] dane_;
    }

    void ustaw(int indeks, int wartosc) { dane_[indeks] = wartosc; }
    int pobierz(int indeks) const { return dane_[indeks]; }

private:
    int rozmiar_;
    int* dane_;
};

int main() {
    Bufor a(3);
    a.ustaw(0, 7);

    Bufor b = a;
    b.ustaw(0, 9);

    std::cout << a.pobierz(0) << ' ' << b.pobierz(0) << '\n';   // 7 9
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Konstruktor kopiujący ma sygnaturę <code>Bufor(const Bufor&amp; inny)</code>.',
                        'Nowa alokacja <code>new int[rozmiar]</code> zapewnia niezależność obiektów.',
                        'Bez własnego konstruktora kopiującego wskaźnik zostałby skopiowany, a nie dane.',
                        'Destruktor zwalnia bufor dokładnie raz na obiekt.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Zasada trzech',
                    'html' => 'Jeśli klasa potrzebuje własnego destruktora, konstruktora kopiującego lub operatora przypisania — zwykle potrzebuje wszystkich trzech. W C++11 można też jawnie zabronić kopiowania: <code>Bufor(const Bufor&amp;) = delete;</code>.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zaimplementuj bufor z głęboką kopią i pokaż niezależność kopii.',
                'instructions' => '<p>Zdefiniuj klasę <code>Bufor</code> przechowującą tablicę <code>int</code> o zadanym rozmiarze. Napisz konstruktor, konstruktor kopiujący i destruktor. Wczytaj <code>n</code>, a następnie <code>n</code> liczb do pierwszego bufora. Utwórz kopię, zmień w kopii pierwszy element na wczytaną wartość <code>nowy</code> i wypisz:</p><pre class="inline-output">oryginal: 5
kopia: 9</pre><p>Wejście: <code>3</code>, liczby <code>5 6 7</code>, potem <code>9</code>. Wypisujesz tylko pierwszy element każdego bufora.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "3\n5 6 7\n9\n",
                'starterCode' => <<<'CPP'
#include <iostream>

class Bufor {
public:
    explicit Bufor(int rozmiar) : rozmiar_(rozmiar), dane_(new int[rozmiar]) {}

    // Napisz konstruktor kopiujący

    // Napisz destruktor

    void ustaw(int indeks, int wartosc) { dane_[indeks] = wartosc; }
    int pobierz(int indeks) const { return dane_[indeks]; }

private:
    int rozmiar_;
    int* dane_;
};

int main() {
    int n;
    std::cin >> n;

    Bufor oryginal(n);
    for (int i = 0; i < n; ++i) {
        int wartosc;
        std::cin >> wartosc;
        oryginal.ustaw(i, wartosc);
    }

    int nowy;
    std::cin >> nowy;

    // Utwórz kopię, zmień pierwszy element i wypisz wyniki

    return 0;
}
CPP,
                'hints' => [
                    'Konstruktor kopiujący: <code>Bufor(const Bufor&amp; inny) : rozmiar_(inny.rozmiar_), dane_(new int[inny.rozmiar_]) { ... }</code>.',
                    'Destruktor: <code>~Bufor() { delete[] dane_; }</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>

class Bufor {
public:
    explicit Bufor(int rozmiar) : rozmiar_(rozmiar), dane_(new int[rozmiar]) {}

    Bufor(const Bufor& inny)
        : rozmiar_(inny.rozmiar_), dane_(new int[inny.rozmiar_]) {
        for (int i = 0; i < rozmiar_; ++i) {
            dane_[i] = inny.dane_[i];
        }
    }

    ~Bufor() {
        delete[] dane_;
    }

    void ustaw(int indeks, int wartosc) { dane_[indeks] = wartosc; }
    int pobierz(int indeks) const { return dane_[indeks]; }

private:
    int rozmiar_;
    int* dane_;
};

int main() {
    int n;
    std::cin >> n;

    Bufor oryginal(n);
    for (int i = 0; i < n; ++i) {
        int wartosc;
        std::cin >> wartosc;
        oryginal.ustaw(i, wartosc);
    }

    int nowy;
    std::cin >> nowy;

    Bufor kopia = oryginal;
    kopia.ustaw(0, nowy);

    std::cout << "oryginal: " << oryginal.pobierz(0) << '\n';
    std::cout << "kopia: " << kopia.pobierz(0) << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Kopia niezależna od oryginału',
                        'mode' => 'output',
                        'stdin' => "3\n5 6 7\n9\n",
                        'expect' => "oryginal: 5\nkopia: 9",
                    ],
                    [
                        'name' => 'Jeden element',
                        'mode' => 'output',
                        'stdin' => "1\n42\n7\n",
                        'expect' => "oryginal: 42\nkopia: 7",
                    ],
                    [
                        'name' => 'Definiuje konstruktor kopiujący',
                        'mode' => 'source',
                        'pattern' => '~Bufor\s*\(\s*const\s+Bufor\s*&\s*inny\s*\)~',
                        'message' => 'Zdefiniuj konstruktor kopiujący Bufor(const Bufor& inny).',
                    ],
                    [
                        'name' => 'Zwalnia pamięć w destruktorze',
                        'mode' => 'source',
                        'pattern' => '~delete\s*\[\s*\]\s*dane_~',
                        'message' => 'Destruktor powinien wywołać delete[] dane_.',
                    ],
                ],
            ],
        ],
    ],
];
