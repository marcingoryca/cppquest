<?php

declare(strict_types=1);

return [
    'id' => 'dziedziczenie',
    'title' => 'Dziedziczenie i polimorfizm',
    'subtitle' => 'Hierarchie typów i wspólny interfejs',
    'description' => 'Buduj hierarchie klas, nadpisuj metody wirtualne i traktuj różne obiekty przez jeden wspólny interfejs.',
    'outcome' => 'Zaprojektujesz abstrakcyjną hierarchię, użyjesz polimorfizmu przez wskaźniki i unikniesz błędów z destruktorami.',
    'level' => 'Zaawansowany',
    'color' => '#fb923c',
    'icon' => 'git-branch',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'dziedziczenie-podstawy',
            'title' => 'Dziedziczenie',
            'summary' => 'Klasa bazowa, pochodna i inicjalizacja konstruktorów.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Tworzyć klasę pochodną od klasy bazowej',
                'Wywoływać konstruktor bazy z listy inicjalizacyjnej',
                'Rozumieć dostęp public, protected i private',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Dziedziczenie opisuje relację „jest” — student <em>jest</em> osobą. Klasa pochodna przejmuje publiczne i chronione składowe bazy, a może dodać własne pola i metody. Konstruktor pochodnej musi najpierw zainicjalizować część bazową.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Osoba i student',
                    'code' => <<<'CPP'
#include <iostream>
#include <string>

class Osoba {
public:
    Osoba(const std::string& imie, int wiek)
        : imie_(imie), wiek_(wiek) {}

    std::string imie() const { return imie_; }
    int wiek() const { return wiek_; }

protected:
    std::string imie_;

private:
    int wiek_;
};

class Student : public Osoba {
public:
    Student(const std::string& imie, int wiek, int nrIndeksu)
        : Osoba(imie, wiek), nrIndeksu_(nrIndeksu) {}

    int nrIndeksu() const { return nrIndeksu_; }

private:
    int nrIndeksu_;
};

int main() {
    Student s("Ala", 21, 12345);
    std::cout << s.imie() << ' ' << s.wiek() << ' ' << s.nrIndeksu() << '\n';
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>class Student : public Osoba</code> — dziedziczenie publiczne zachowuje publiczny interfejs bazy.',
                        '<code>Osoba(imie, wiek)</code> na liście inicjalizacyjnej wywołuje konstruktor bazy.',
                        '<code>protected</code> daje dostęp klasom pochodnym, ale nie światu zewnętrznemu.',
                        'Pola prywatne bazy (<code>wiek_</code>) są niedostępne w pochodnej — korzystaj z getterów.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Dziedzicz, gdy relacja naprawdę zachodzi',
                    'html' => 'Dziedziczenie publiczne oznacza „jest”. Jeśli klasa tylko <em>korzysta</em> z innej, lepsze będzie pole składowe (kompozycja). Nadużywanie dziedziczenia prowadzi do sztywnych, trudnych w utrzymaniu hierarchii.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Utwórz klasę Student dziedziczącą po Osoba.',
                'instructions' => '<p>Zdefiniuj klasę <code>Osoba</code> z polami <code>std::string imie_</code> i <code>int wiek_</code> oraz getterami. Następnie klasę <code>Student : public Osoba</code> z polem <code>int nrIndeksu_</code>. Wczytaj <code>imie wiek nr</code> i wypisz:</p><pre class="inline-output">Osoba: Ala, 21
Student: Ala, 21, nr 12345</pre>',
                'filename' => 'main.cpp',
                'inputExample' => "Ala 21 12345\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <string>

class Osoba {
public:
    Osoba(const std::string& imie, int wiek)
        : imie_(imie), wiek_(wiek) {}

    std::string imie() const { return imie_; }
    int wiek() const { return wiek_; }

private:
    std::string imie_;
    int wiek_;
};

// Zdefiniuj klasę Student

int main() {
    std::string imie;
    int wiek;
    int nr;
    std::cin >> imie >> wiek >> nr;

    // Utwórz obiekty i wypisz wynik

    return 0;
}
CPP,
                'hints' => [
                    'Konstruktor studenta wywołuje <code>Osoba(imie, wiek)</code> i inicjalizuje <code>nrIndeksu_</code>.',
                    'Gettery bazy są publiczne, więc <code>student.imie()</code> działa bez dodatkowego kodu.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <string>

class Osoba {
public:
    Osoba(const std::string& imie, int wiek)
        : imie_(imie), wiek_(wiek) {}

    std::string imie() const { return imie_; }
    int wiek() const { return wiek_; }

private:
    std::string imie_;
    int wiek_;
};

class Student : public Osoba {
public:
    Student(const std::string& imie, int wiek, int nrIndeksu)
        : Osoba(imie, wiek), nrIndeksu_(nrIndeksu) {}

    int nrIndeksu() const { return nrIndeksu_; }

private:
    int nrIndeksu_;
};

int main() {
    std::string imie;
    int wiek;
    int nr;
    std::cin >> imie >> wiek >> nr;

    Osoba osoba(imie, wiek);
    Student student(imie, wiek, nr);

    std::cout << "Osoba: " << osoba.imie() << ", " << osoba.wiek() << '\n';
    std::cout << "Student: " << student.imie() << ", " << student.wiek()
              << ", nr " << student.nrIndeksu() << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Ala, 21 lat',
                        'mode' => 'output',
                        'stdin' => "Ala 21 12345\n",
                        'expect' => "Osoba: Ala, 21\nStudent: Ala, 21, nr 12345",
                    ],
                    [
                        'name' => 'Inne dane',
                        'mode' => 'output',
                        'stdin' => "Tomek 19 777\n",
                        'expect' => "Osoba: Tomek, 19\nStudent: Tomek, 19, nr 777",
                    ],
                    [
                        'name' => 'Dziedziczy publicznie',
                        'mode' => 'source',
                        'pattern' => '~class\s+Student\s*:\s*public\s+Osoba~',
                        'message' => 'Klasa Student ma dziedziczyć publicznie po Osoba.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'metody-wirtualne',
            'title' => 'Metody wirtualne',
            'summary' => 'virtual, override i wywołania przez wskaźnik do bazy.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Nadpisywać metody wirtualne w klasach pochodnych',
                'Wywoływać metodę polimorficznie przez referencję do bazy',
                'Stosować override jako kontrolę kompilatora',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Bez <code>virtual</code> wywołanie metody przez wskaźnik do bazy użyje wersji z bazy. Słowo <code>virtual</code> włącza <strong>dynamiczne wiązanie</strong>: program wybierze implementację na podstawie rzeczywistego typu obiektu. <code>override</code> (C++11) nie jest obowiązkowe, ale pozwala kompilatorowi wychwycić literówki w sygnaturze.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Zwierzęta mówią własnym głosem',
                    'code' => <<<'CPP'
#include <iostream>
#include <memory>
#include <string>
#include <vector>

class Zwierze {
public:
    virtual ~Zwierze() {}
    virtual std::string dajGlos() const = 0;
    virtual std::string nazwa() const = 0;
};

class Pies : public Zwierze {
public:
    std::string dajGlos() const override { return "Hau"; }
    std::string nazwa() const override { return "pies"; }
};

class Kot : public Zwierze {
public:
    std::string dajGlos() const override { return "Miau"; }
    std::string nazwa() const override { return "kot"; }
};

int main() {
    std::vector<std::unique_ptr<Zwierze>> zwierzeta;
    zwierzeta.emplace_back(new Pies());
    zwierzeta.emplace_back(new Kot());

    for (const auto& zwierze : zwierzeta) {
        std::cout << zwierze->nazwa() << ": " << zwierze->dajGlos() << '\n';
    }
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>= 0</code> oznacza metodę czysto wirtualną — klasa staje się abstrakcyjna.',
                        '<code>override</code> wymaga, aby metoda faktycznie nadpisywała wirtualną metodę bazy.',
                        '<code>virtual ~Zwierze()</code> jest konieczny, gdy usuwamy obiekt pochodny przez wskaźnik do bazy.',
                        'Kolekcja <code>vector&lt;unique_ptr&lt;Zwierze&gt;&gt;</code> przechowuje różne typy pod jednym interfejsem.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Brak virtual w destruktorze to wyciek',
                    'html' => 'Jeśli <code>delete</code> wykona się przez wskaźnik do bazy bez wirtualnego destruktora, destruktor klasy pochodnej nie zostanie wywołany. Zasoby obiektu pochodnego wyciekną. W hierarchii polimorficznej destruktor bazy zawsze powinien być wirtualny.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Wypisz głosy zwierząt, wywołując metodę wirtualną.',
                'instructions' => '<p>Zdefiniuj abstrakcyjną klasę <code>Zwierze</code> z czysto wirtualną metodą <code>std::string dajGlos() const</code> oraz wirtualnym destruktorem. Klasy <code>Pies</code> i <code>Kot</code> mają zwracać odpowiednio <code>Hau</code> i <code>Miau</code>. Wczytaj <code>n</code>, a potem <code>n</code> znaków (<code>p</code> — pies, <code>k</code> — kot). Wypisz głosy w kolejności wejścia, a na końcu:</p><pre class="inline-output">Hau
Miau
Hau
zwierzeta: 3</pre>',
                'filename' => 'main.cpp',
                'inputExample' => "3\np k p\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <memory>
#include <string>
#include <vector>

class Zwierze {
public:
    // Dodaj wirtualny destruktor i czysto wirtualną metodę dajGlos

};

// Zdefiniuj klasy Pies i Kot

int main() {
    int n;
    std::cin >> n;

    std::vector<std::unique_ptr<Zwierze>> zwierzeta;
    for (int i = 0; i < n; ++i) {
        char kod;
        std::cin >> kod;
        // Dodaj właściwe zwierzę
    }

    // Wypisz głosy i liczbę zwierząt

    return 0;
}
CPP,
                'hints' => [
                    'Metoda czysto wirtualna: <code>virtual std::string dajGlos() const = 0;</code>.',
                    'Dodawanie: <code>zwierzeta.emplace_back(new Pies());</code> dla <code>p</code>.',
                    'Głos: <code>zwierze-&gt;dajGlos()</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <memory>
#include <string>
#include <vector>

class Zwierze {
public:
    virtual ~Zwierze() {}
    virtual std::string dajGlos() const = 0;
};

class Pies : public Zwierze {
public:
    std::string dajGlos() const override { return "Hau"; }
};

class Kot : public Zwierze {
public:
    std::string dajGlos() const override { return "Miau"; }
};

int main() {
    int n;
    std::cin >> n;

    std::vector<std::unique_ptr<Zwierze>> zwierzeta;
    for (int i = 0; i < n; ++i) {
        char kod;
        std::cin >> kod;
        if (kod == 'p') {
            zwierzeta.emplace_back(new Pies());
        } else {
            zwierzeta.emplace_back(new Kot());
        }
    }

    for (const auto& zwierze : zwierzeta) {
        std::cout << zwierze->dajGlos() << '\n';
    }
    std::cout << "zwierzeta: " << zwierzeta.size() << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Pies, kot, pies',
                        'mode' => 'output',
                        'stdin' => "3\np k p\n",
                        'expect' => "Hau\nMiau\nHau\nzwierzeta: 3",
                    ],
                    [
                        'name' => 'Tylko koty',
                        'mode' => 'output',
                        'stdin' => "2\nk k\n",
                        'expect' => "Miau\nMiau\nzwierzeta: 2",
                    ],
                    [
                        'name' => 'Używa virtual',
                        'mode' => 'source',
                        'pattern' => '~virtual\s+std::string\s+dajGlos\s*\(\s*\)\s*const~',
                        'message' => 'Zdefiniuj wirtualną metodę dajGlos.',
                    ],
                    [
                        'name' => 'Nadpisuje z override',
                        'mode' => 'source',
                        'pattern' => '~dajGlos\s*\(\s*\)\s*const\s+override~',
                        'message' => 'Użyj override w klasach pochodnych.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'klasy-abstrakcyjne',
            'title' => 'Klasy abstrakcyjne',
            'summary' => 'Czysto wirtualny interfejs i wirtualny destruktor.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Definiować klasę abstrakcyjną z metodami = 0',
                'Implementować różne warianty w klasach pochodnych',
                'Pisać funkcje operujące na interfejsie, nie na konkretnym typie',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Klasa z co najmniej jedną metodą czysto wirtualną jest <strong>abstrakcyjna</strong> — nie można utworzyć jej obiektu. Stanowi kontrakt: „każdy kształt potrafi policzyć pole”. Funkcja przyjmująca <code>const Figura&amp;</code> działa z każdą implementacją i nie musi znać szczegółów.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Abstrakcyjna figura',
                    'code' => <<<'CPP'
#include <iostream>
#include <memory>
#include <vector>

class Figura {
public:
    virtual ~Figura() {}
    virtual double pole() const = 0;
};

class Kolo : public Figura {
public:
    explicit Kolo(double r) : r_(r) {}
    double pole() const override { return 3.14159 * r_ * r_; }

private:
    double r_;
};

class Trojkat : public Figura {
public:
    Trojkat(double a, double h) : a_(a), h_(h) {}
    double pole() const override { return 0.5 * a_ * h_; }

private:
    double a_;
    double h_;
};

double sumaPol(const std::vector<std::unique_ptr<Figura>>& figury) {
    double suma = 0;
    for (const auto& figura : figury) {
        suma += figura->pole();
    }
    return suma;
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>double pole() const = 0;</code> nie ma ciała — implementacja należy do klas pochodnych.',
                        'Funkcja <code>sumaPol</code> zależy tylko od interfejsu <code>Figura</code>.',
                        'Dodanie nowej figury nie wymaga zmian w <code>sumaPol</code> — to otwarte na rozszerzenia.',
                        'Klasa abstrakcyjna może mieć pola i zwykłe metody współdzielone przez pochodne.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Programuj do interfejsu',
                    'html' => 'Parametry funkcji deklaruj jako referencję lub wskaźnik do klasy bazowej. Kod, który zna tylko konkretny typ, trzeba zmieniać przy każdej nowej implementacji. Interfejs pozwala rozszerzać system bez modyfikowania istniejących funkcji.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Policz łączne pole koła i trójkąta przez interfejs Figura.',
                'instructions' => '<p>Zdefiniuj abstrakcyjną klasę <code>Figura</code> z czysto wirtualnym <code>double pole() const</code> i wirtualnym destruktorem. Utwórz klasy <code>Kolo</code> (promień) i <code>Trojkat</code> (podstawa, wysokość). Wczytaj <code>n</code>, a potem <code>n</code> opisów figur:</p><pre class="inline-output">k 2
t 3 4</pre><p>Dla każdej figury wypisz jej pole z dwoma miejscami po przecinku, a na końcu łączną sumę:</p><pre class="inline-output">pole: 12.57
pole: 6.00
suma: 18.57</pre><p>Użyj <code>3.14159</code> jako wartości π.</p>',
                'filename' => 'main.cpp',
                'inputExample' => "2\nk 2\nt 3 4\n",
                'starterCode' => <<<'CPP'
#include <iostream>
#include <iomanip>
#include <memory>
#include <vector>

class Figura {
public:
    // Wirtualny destruktor i czysto wirtualne pole()

};

// Zdefiniuj klasy Kolo i Trojkat

int main() {
    int n;
    std::cin >> n;

    std::vector<std::unique_ptr<Figura>> figury;
    for (int i = 0; i < n; ++i) {
        char typ;
        std::cin >> typ;
        if (typ == 'k') {
            double r;
            std::cin >> r;
            // Dodaj koło
        } else {
            double a;
            double h;
            std::cin >> a >> h;
            // Dodaj trójkąt
        }
    }

    // Wypisz pola i sumę

    return 0;
}
CPP,
                'hints' => [
                    'Koło: <code>3.14159 * r * r</code>; trójkąt: <code>0.5 * a * h</code>.',
                    'Sumę zbieraj w pętli: <code>suma += figura-&gt;pole();</code>.',
                ],
                'solution' => <<<'CPP'
#include <iostream>
#include <iomanip>
#include <memory>
#include <vector>

class Figura {
public:
    virtual ~Figura() {}
    virtual double pole() const = 0;
};

class Kolo : public Figura {
public:
    explicit Kolo(double r) : r_(r) {}
    double pole() const override { return 3.14159 * r_ * r_; }

private:
    double r_;
};

class Trojkat : public Figura {
public:
    Trojkat(double a, double h) : a_(a), h_(h) {}
    double pole() const override { return 0.5 * a_ * h_; }

private:
    double a_;
    double h_;
};

int main() {
    int n;
    std::cin >> n;

    std::vector<std::unique_ptr<Figura>> figury;
    for (int i = 0; i < n; ++i) {
        char typ;
        std::cin >> typ;
        if (typ == 'k') {
            double r;
            std::cin >> r;
            figury.emplace_back(new Kolo(r));
        } else {
            double a;
            double h;
            std::cin >> a >> h;
            figury.emplace_back(new Trojkat(a, h));
        }
    }

    double suma = 0;
    std::cout << std::fixed << std::setprecision(2);
    for (const auto& figura : figury) {
        double pole = figura->pole();
        suma += pole;
        std::cout << "pole: " << pole << '\n';
    }
    std::cout << "suma: " << suma << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Koło i trójkąt',
                        'mode' => 'output',
                        'stdin' => "2\nk 2\nt 3 4\n",
                        'expect' => "pole: 12.57\npole: 6.00\nsuma: 18.57",
                    ],
                    [
                        'name' => 'Dwa trójkąty',
                        'mode' => 'output',
                        'stdin' => "2\nt 2 5\nt 4 1\n",
                        'expect' => "pole: 5.00\npole: 2.00\nsuma: 7.00",
                    ],
                    [
                        'name' => 'Definiuje metodę czysto wirtualną',
                        'mode' => 'source',
                        'pattern' => '~virtual\s+double\s+pole\s*\(\s*\)\s*const\s*=\s*0~',
                        'message' => 'Metoda pole() musi być czysto wirtualna (= 0).',
                    ],
                    [
                        'name' => 'Ma wirtualny destruktor',
                        'mode' => 'source',
                        'pattern' => '#virtual\s+~\s*Figura#',
                        'message' => 'Dodaj wirtualny destruktor do klasy Figura.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'projekt-hierarchia',
            'title' => 'Projekt: system kadrowy',
            'summary' => 'Hierarchia pracowników, sortowanie i sumowanie przez interfejs.',
            'minutes' => 22,
            'xp' => 50,
            'objectives' => [
                'Zaprojektować abstrakcyjną hierarchię z dwiema implementacjami',
                'Przechowywać obiekty pochodne w kolekcji unique_ptr',
                'Sortować polimorficzne obiekty własnym komparatorem',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Czas połączyć dziedziczenie, polimorfizm i kontenery. Zbudujesz hierarchię pracowników: klasa abstrakcyjna <code>Pracownik</code> definiuje <code>pensja()</code>, a klasy <code>Etatowy</code> i <code>Godzinowy</code> liczą ją inaczej. Cały system operuje wyłącznie na interfejsie.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Szkielet projektu',
                    'code' => <<<'CPP'
#include <algorithm>
#include <iostream>
#include <memory>
#include <string>
#include <vector>

class Pracownik {
public:
    explicit Pracownik(std::string imie) : imie_(std::move(imie)) {}
    virtual ~Pracownik() {}
    virtual double pensja() const = 0;
    std::string imie() const { return imie_; }

protected:
    std::string imie_;
};

class Etatowy : public Pracownik {
public:
    Etatowy(std::string imie, double podstawa)
        : Pracownik(std::move(imie)), podstawa_(podstawa) {}
    double pensja() const override { return podstawa_; }

private:
    double podstawa_;
};

double sumaPensji(const std::vector<std::unique_ptr<Pracownik>>& ludzie) {
    double suma = 0;
    for (const auto& osoba : ludzie) {
        suma += osoba->pensja();
    }
    return suma;
}
CPP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::move(imie)</code> przenosi łańcuch do pola zamiast go kopiować.',
                        'Sortowanie po pensji: lambda porównuje <code>a-&gt;pensja() &gt; b-&gt;pensja()</code>.',
                        'Sortowanie <code>unique_ptr</code> przenosi wskaźniki, nie obiekty — jest tanie.',
                        'Funkcja sumująca nie wie, czy pracownik jest etatowy, czy godzinowy.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Dodawanie nowego typu',
                    'html' => 'Nowy typ pracownika (np. prowizyjny) wymaga tylko nowej klasy dziedziczącej po <code>Pracownik</code>. Sortowanie, sumowanie i wypisywanie działają bez zmian — to zaleta projektowania względem interfejsu.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj system kadrowy z sortowaniem według pensji.',
                'instructions' => '<p>Zdefiniuj abstrakcyjną klasę <code>Pracownik</code> z metodami <code>imie()</code> i czysto wirtualną <code>double pensja() const</code>. Klasy:</p><ul><li><code>Etatowy</code> — imię i podstawa, pensja równa podstawie,</li><li><code>Godzinowy</code> — imię, stawka i liczba godzin, pensja = stawka × godziny.</li></ul><p>Wczytaj <code>n</code>, a potem <code>n</code> wierszy: <code>e imie podstawa</code> lub <code>g imie stawka godziny</code>. Wypisz pracowników malejąco według pensji, a na końcu sumę:</p><pre class="inline-output">Marta: 4800.00
Ala: 4000.00
Tomek: 2100.00
suma: 10900.00</pre><p>Przy równej pensji zachowaj kolejność wejścia (użyj stabilnego sortowania lub komparatora bez zmiany kolejności równych).</p>',
                'filename' => 'main.cpp',
                'inputExample' => "3\ne Ala 4000\ng Tomek 35 60\ne Marta 4800\n",
                'starterCode' => <<<'CPP'
#include <algorithm>
#include <iostream>
#include <iomanip>
#include <memory>
#include <string>
#include <vector>

class Pracownik {
public:
    explicit Pracownik(std::string imie) : imie_(std::move(imie)) {}
    virtual ~Pracownik() {}

    virtual double pensja() const = 0;
    std::string imie() const { return imie_; }

protected:
    std::string imie_;
};

// Zdefiniuj klasy Etatowy i Godzinowy

int main() {
    int n;
    std::cin >> n;

    std::vector<std::unique_ptr<Pracownik>> ludzie;

    for (int i = 0; i < n; ++i) {
        char typ;
        std::string imie;
        std::cin >> typ >> imie;

        if (typ == 'e') {
            double podstawa;
            std::cin >> podstawa;
            // Dodaj pracownika etatowego
        } else {
            double stawka;
            double godziny;
            std::cin >> stawka >> godziny;
            // Dodaj pracownika godzinowego
        }
    }

    // Posortuj i wypisz

    return 0;
}
CPP,
                'hints' => [
                    'Użyj <code>std::stable_sort</code> z komparatorem <code>a-&gt;pensja() &gt; b-&gt;pensja()</code>.',
                    'Sumę policz w pętli po posortowaniu i wypisz z <code>std::fixed &lt;&lt; std::setprecision(2)</code>.',
                ],
                'solution' => <<<'CPP'
#include <algorithm>
#include <iostream>
#include <iomanip>
#include <memory>
#include <string>
#include <vector>

class Pracownik {
public:
    explicit Pracownik(std::string imie) : imie_(std::move(imie)) {}
    virtual ~Pracownik() {}

    virtual double pensja() const = 0;
    std::string imie() const { return imie_; }

protected:
    std::string imie_;
};

class Etatowy : public Pracownik {
public:
    Etatowy(std::string imie, double podstawa)
        : Pracownik(std::move(imie)), podstawa_(podstawa) {}

    double pensja() const override { return podstawa_; }

private:
    double podstawa_;
};

class Godzinowy : public Pracownik {
public:
    Godzinowy(std::string imie, double stawka, double godziny)
        : Pracownik(std::move(imie)), stawka_(stawka), godziny_(godziny) {}

    double pensja() const override { return stawka_ * godziny_; }

private:
    double stawka_;
    double godziny_;
};

int main() {
    int n;
    std::cin >> n;

    std::vector<std::unique_ptr<Pracownik>> ludzie;

    for (int i = 0; i < n; ++i) {
        char typ;
        std::string imie;
        std::cin >> typ >> imie;

        if (typ == 'e') {
            double podstawa;
            std::cin >> podstawa;
            ludzie.emplace_back(new Etatowy(imie, podstawa));
        } else {
            double stawka;
            double godziny;
            std::cin >> stawka >> godziny;
            ludzie.emplace_back(new Godzinowy(imie, stawka, godziny));
        }
    }

    std::stable_sort(ludzie.begin(), ludzie.end(),
        [](const std::unique_ptr<Pracownik>& a, const std::unique_ptr<Pracownik>& b) {
            return a->pensja() > b->pensja();
        });

    double suma = 0;
    std::cout << std::fixed << std::setprecision(2);
    for (const auto& osoba : ludzie) {
        suma += osoba->pensja();
        std::cout << osoba->imie() << ": " << osoba->pensja() << '\n';
    }
    std::cout << "suma: " << suma << '\n';
    return 0;
}
CPP,
                'tests' => [
                    [
                        'name' => 'Trzech pracowników',
                        'mode' => 'output',
                        'stdin' => "3\ne Ala 4000\ng Tomek 35 60\ne Marta 4800\n",
                        'expect' => "Marta: 4800.00\nAla: 4000.00\nTomek: 2100.00\nsuma: 10900.00",
                    ],
                    [
                        'name' => 'Równe pensje',
                        'mode' => 'output',
                        'stdin' => "3\ne Ola 3000\ng Jan 60 50\ne Ewa 3000\n",
                        'expect' => "Ola: 3000.00\nJan: 3000.00\nEwa: 3000.00\nsuma: 9000.00",
                    ],
                    [
                        'name' => 'Jeden pracownik godzinowy',
                        'mode' => 'output',
                        'stdin' => "1\ng Kuba 25 40\n",
                        'expect' => "Kuba: 1000.00\nsuma: 1000.00",
                    ],
                    [
                        'name' => 'Używa metody czysto wirtualnej',
                        'mode' => 'source',
                        'pattern' => '~virtual\s+double\s+pensja\s*\(\s*\)\s*const\s*=\s*0~',
                        'message' => 'Pracownik ma mieć czysto wirtualną metodę pensja().',
                    ],
                    [
                        'name' => 'Sortuje po pensji',
                        'mode' => 'source',
                        'pattern' => '~std::(?:stable_)?sort\s*\(~',
                        'message' => 'Posortuj pracowników algorytmem std::sort lub std::stable_sort.',
                    ],
                ],
            ],
        ],
    ],
];
