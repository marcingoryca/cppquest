<?php

declare(strict_types=1);

return [
    'id' => 'dziedziczenie',
    'title' => 'Inheritance and polymorphism',
    'subtitle' => 'Type hierarchies and a common interface',
    'description' => 'Build class hierarchies, override virtual methods, and treat different objects through one common interface.',
    'outcome' => 'You will design an abstract hierarchy, use polymorphism through pointers and avoid errors with destructors.',
    'level' => 'Advanced',
    'color' => '#fb923c',
    'icon' => 'git-branch',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'dziedziczenie-podstawy',
            'title' => 'Inheritance',
            'summary' => 'Base class, derived class and constructor initialization.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Create a class derived from the base class',
                'Call the database constructor from the initialization list',
                'Understand public, protected and private access',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Inheritance describes the "is" — student <em>is </em> person relationship. The derived class takes over the public and protected components of the database, and can add its own fields and methods. The derivative constructor must first initialize the base part.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Person and student',
                    'code' => '#include <iostream>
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
    std::cout << s.imie() << \' \' << s.wiek() << \' \' << s.nrIndeksu() << \'\\n\';
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>class Student : public Osoba </code> — public inheritance preserves the public interface of the database.',
                        '<code>Osoba(imie, wiek)</code> calls the database constructor in the initialization list.',
                        '<code>protected </code> gives access to derived classes, but not to the outside world.',
                        'Private database fields (<code>wiek_</code>) are unavailable in the derivative — use getters.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Inherit when the relationship actually exists',
                    'html' => 'Public inheritance means "is". If a class only <em>uses </em> another class, a component field (composition) will be better. The abuse of inheritance leads to rigid hierarchies that are difficult to maintain.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Create a Student class that inherits from Person.',
                'instructions' => '<p>Define a class <code>Osoba </code> with <code>std::string imie_</code> and <code>int wiek_</code> fields and getters. Then the <code>Student : public Osoba </code> class with the <code>int nrIndeksu_</code> field. Load <code>imie wiek nr </code> and print:</p><pre class="inline-output">Osoba: Ala, 21
Student: Ala, 21, nr 12345 </pre>',
                'filename' => 'main.cpp',
                'inputExample' => 'Ala 21 12345',
                'starterCode' => '#include <iostream>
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

// Define the Student class

int main() {
    std::string imie;
    int wiek;
    int nr;
    std::cin >> imie >> wiek >> nr;

    // Create objects and output the result

    return 0;
}',
                'hints' => [
                    'The student constructor calls <code>Osoba(imie, wiek)</code> and initializes <code>nrIndeksu_</code>.',
                    'The database getters are public, so <code>student.imie()</code> works without additional code.',
                ],
                'solution' => '#include <iostream>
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

    std::cout << "Osoba: " << osoba.imie() << ", " << osoba.wiek() << \'\\n\';
    std::cout << "Student: " << student.imie() << ", " << student.wiek()
              << ", nr " << student.nrIndeksu() << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Ala, 21 years old',
                        'mode' => 'output',
                        'stdin' => 'Ala 21 12345
',
                        'expect' => 'Osoba: Ala, 21
Student: Ala, 21, nr 12345',
                    ],
                    [
                        'name' => 'Other data',
                        'mode' => 'output',
                        'stdin' => 'Tomek 19 777
',
                        'expect' => 'Osoba: Tomek, 19
Student: Tomek, 19, nr 777',
                    ],
                    [
                        'name' => 'Inherits publicly',
                        'mode' => 'source',
                        'pattern' => '~class\\s+Student\\s*:\\s*public\\s+Osoba~',
                        'message' => 'The Student class is supposed to publicly inherit from Person.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'metody-wirtualne',
            'title' => 'Virtual methods',
            'summary' => 'virtual, override and calls via a pointer to the database.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Override virtual methods in derived classes',
                'Call a method polymorphically by reference to the database',
                'Use override as a compiler check',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Without <code>virtual </code>, calling the method through a pointer to the database will use the version from the database. The word <code>virtual </code> enables <strong>dynamic binding </strong>: the program will choose an implementation based on the actual type of the object. <code>override </code> (C++11) is not mandatory, but allows the compiler to catch typos in the signature.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Animals speak with their own voice',
                    'code' => '#include <iostream>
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
        std::cout << zwierze->nazwa() << ": " << zwierze->dajGlos() << \'\\n\';
    }
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>= 0 </code> means a purely virtual method — the class becomes abstract.',
                        '<code>override </code> requires that the method actually overrides the virtual base method.',
                        '<code>virtual ~Zwierze()</code> is necessary when we remove a derived object through a pointer to the database.',
                        'The <code>vector&lt;unique_ptr&lt;Zwierze&gt;&gt; </code> collection stores different types under a single interface.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'The lack of virtual in the destructor is a leak',
                    'html' => 'If <code>delete </code> is executed through a base pointer without a virtual destructor, the destructor of the derived class will not be called. The resources of the derived object will leak. In a polymorphic hierarchy, the database destructor should always be virtual.',
                ],
            ],
            'exercise' => [
                'prompt' => 'List animal voices by calling the virtual method.',
                'instructions' => '<p>Define an abstract class <code>Zwierze </code> with a purely virtual method <code>std::string dajGlos() const </code> and a virtual destructor. The <code>Pies </code> and <code>Kot </code> classes are expected to return <code>Hau </code> and <code>Miau </code>, respectively. Load <code>n </code> and then <code>n </code> characters (<code>p </code> — dog, <code>k </code> — cat). List the votes in order of input, and finally:</p><pre class="inline-output">Hau
Miau
Hau
zwierzeta: 3 </pre>',
                'filename' => 'main.cpp',
                'inputExample' => '3
p k p',
                'starterCode' => '#include <iostream>
#include <memory>
#include <string>
#include <vector>

class Zwierze {
public:
    // Add a virtual destructor and a purely virtual dajGlos method

};

// Define the Dog and Cat classes

int main() {
    int n;
    std::cin >> n;

    std::vector<std::unique_ptr<Zwierze>> zwierzeta;
    for (int i = 0; i < n; ++i) {
        char kod;
        std::cin >> kod;
        // Add the correct animal
    }

    // List the voices and number of animals

    return 0;
}',
                'hints' => [
                    'Pure virtual method: <code>virtual std::string dajGlos() const = 0; </code>.',
                    'Adding: <code>zwierzeta.emplace_back(new Pies()); </code> for <code>p </code>.',
                    'Voice: <code>zwierze-&gt;dajGlos()</code>.',
                ],
                'solution' => '#include <iostream>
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
        if (kod == \'p\') {
            zwierzeta.emplace_back(new Pies());
        } else {
            zwierzeta.emplace_back(new Kot());
        }
    }

    for (const auto& zwierze : zwierzeta) {
        std::cout << zwierze->dajGlos() << \'\\n\';
    }
    std::cout << "zwierzeta: " << zwierzeta.size() << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Dog, cat, dog',
                        'mode' => 'output',
                        'stdin' => '3
p k p
',
                        'expect' => 'Hau
Miau
Hau
zwierzeta: 3',
                    ],
                    [
                        'name' => 'Only cats',
                        'mode' => 'output',
                        'stdin' => '2
k k
',
                        'expect' => 'Miau
Miau
zwierzeta: 2',
                    ],
                    [
                        'name' => 'Uses virtual',
                        'mode' => 'source',
                        'pattern' => '~virtual\\s+std::string\\s+dajGlos\\s*\\(\\s*\\)\\s*const~',
                        'message' => 'Define the virtual method najGlos.',
                    ],
                    [
                        'name' => 'Overwrites with override',
                        'mode' => 'source',
                        'pattern' => '~dajGlos\\s*\\(\\s*\\)\\s*const\\s+override~',
                        'message' => 'Use override in derived classes.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'klasy-abstrakcyjne',
            'title' => 'Abstract classes',
            'summary' => 'Pure virtual interface and virtual destructor.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Define an abstract class with methods = 0',
                'Implement variants in derived classes',
                'Write functions that operate on an interface, not a specific type',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A class with at least one purely virtual method is <strong>abstract </strong> — you cannot create an object of it. It constitutes a contract: "every shape can count the area." A function taking <code>const Figura&amp; </code> works with any implementation and does not need to know the details.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Abstract figure',
                    'code' => '#include <iostream>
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
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>double pole() const = 0; </code> has no body — the implementation belongs to derived classes.',
                        'The <code>sumaPol </code> function depends only on the <code>Figura </code> interface.',
                        'Adding a new figure does not require changes to <code>sumaPol </code> — it is open to extensions.',
                        'An abstract class can have fields and regular methods shared by its derivatives.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Program to interface',
                    'html' => 'Declare function parameters as a reference or pointer to the base class. Code that only knows a specific type must be changed with each new implementation. The interface allows you to extend the system without modifying existing functions.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Calculate the total area of a circle and triangle via the Figure interface.',
                'instructions' => '<p>Define an abstract class <code>Figura </code> with a purely virtual <code>double pole() const </code> and a virtual destructor. Create the classes <code>Kolo </code> (radius) and <code>Trojkat </code> (base, height). Load <code>n </code> and then <code>n </code> for figure descriptions:</p><pre class="inline-output">k 2
t 3 4 </pre><p>For each figure, write its area with two decimal places and finally the total sum:</p><pre class="inline-output">pole: 12.57
pole: 6.00
suma: 18.57 </pre><p>Use <code>3.14159 </code> as the π value.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '2
k 2
t 3 4',
                'starterCode' => '#include <iostream>
#include <iomanip>
#include <memory>
#include <vector>

class Figura {
public:
    // Virtual destructor and purely virtual field()

};

// Define the Circle and Triangle classes

int main() {
    int n;
    std::cin >> n;

    std::vector<std::unique_ptr<Figura>> figury;
    for (int i = 0; i < n; ++i) {
        char typ;
        std::cin >> typ;
        if (typ == \'k\') {
            double r;
            std::cin >> r;
            // Add a circle
        } else {
            double a;
            double h;
            std::cin >> a >> h;
            // Add a triangle
        }
    }

    // List the fields and the total

    return 0;
}',
                'hints' => [
                    'Circle: <code>3.14159 * r * r </code>; triangle: <code>0.5 * a * h </code>.',
                    'Collect the sum in a loop: <code>suma += figura-&gt;pole(); </code>.',
                ],
                'solution' => '#include <iostream>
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
        if (typ == \'k\') {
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
        std::cout << "pole: " << pole << \'\\n\';
    }
    std::cout << "suma: " << suma << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Circle and triangle',
                        'mode' => 'output',
                        'stdin' => '2
k 2
t 3 4
',
                        'expect' => 'pole: 12.57
pole: 6.00
suma: 18.57',
                    ],
                    [
                        'name' => 'Two triangles',
                        'mode' => 'output',
                        'stdin' => '2
t 2 5
t 4 1
',
                        'expect' => 'pole: 5.00
pole: 2.00
suma: 7.00',
                    ],
                    [
                        'name' => 'Defines a purely virtual method',
                        'mode' => 'source',
                        'pattern' => '~virtual\\s+double\\s+pole\\s*\\(\\s*\\)\\s*const\\s*=\\s*0~',
                        'message' => 'The pole() method must be purely virtual (= 0).',
                    ],
                    [
                        'name' => 'Has a virtual destructor',
                        'mode' => 'source',
                        'pattern' => '#virtual\\s+~\\s*Figura#',
                        'message' => 'Add a virtual destructor to the Figure class.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'projekt-hierarchia',
            'title' => 'Project: HR system',
            'summary' => 'Employee hierarchy, sorting and summing via interface.',
            'minutes' => 22,
            'xp' => 50,
            'objectives' => [
                'Design an abstract hierarchy with two implementations',
                'Store derived objects in the unique_ptr collection',
                'Sort polymorphic objects with its own comparator',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'It\'s time to combine inheritance, polymorphism and containers. You will build an employee hierarchy: the abstract class <code>Pracownik </code> defines <code>pensja()</code>, and the classes <code>Etatowy </code> and <code>Godzinowy </code> count it differently. The entire system operates solely on the interface.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Project skeleton',
                    'code' => '#include <algorithm>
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
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::move(imie)</code> moves the string to the field instead of copying it.',
                        'Sorting by salary: lambda compares <code>a-&gt;pensja() &gt; b-&gt;pensja()</code>.',
                        'The <code>unique_ptr </code> sort moves pointers, not objects — it\'s cheap.',
                        'The totalizer function does not know whether the employee is salaried or hourly.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Adding a new type',
                    'html' => 'A new type of employee (e.g. commission worker) only requires a new class inheriting from <code>Pracownik </code>. Sorting, summing, and listing remain unchanged — a design advantage over the interface.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Build an HR system with sorting by salary.',
                'instructions' => '<p>Define an abstract class <code>Pracownik </code> with methods <code>imie()</code> and a purely virtual class <code>double pensja() const </code>. Classes:</p><ul><li><code>Etatowy </code> — name and base, salary equal to the base,</li><li><code>Godzinowy </code> — name, rate and number of hours, salary = rate × hours.</li></ul><p>Load <code>n </code> and then <code>n </code> lines: <code>e imie podstawa </code> or <code>g imie stawka godziny </code>. List the employees descending by salary and finally the sum:</p><pre class="inline-output">Marta: 4800.00
Ala: 4000.00
Tomek: 2100.00
suma: 10900.00 </pre><p>For equal salaries, keep the input order (use stable sort or comparator without changing the order of equals).</p>',
                'filename' => 'main.cpp',
                'inputExample' => '3
e Ala 4000
g Tomek 35 60
e Marta 4800',
                'starterCode' => '#include <algorithm>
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

// Define the Full Time and Hourly classes

int main() {
    int n;
    std::cin >> n;

    std::vector<std::unique_ptr<Pracownik>> ludzie;

    for (int i = 0; i < n; ++i) {
        char typ;
        std::string imie;
        std::cin >> typ >> imie;

        if (typ == \'e\') {
            double podstawa;
            std::cin >> podstawa;
            // Add a full-time employee
        } else {
            double stawka;
            double godziny;
            std::cin >> stawka >> godziny;
            // Add an hourly employee
        }
    }

    // Sort and list

    return 0;
}',
                'hints' => [
                    'Use <code>std::stable_sort </code> with the comparator <code>a-&gt;pensja() &gt; b-&gt;pensja()</code>.',
                    'Calculate the sum in a loop after sorting and print it with <code>std::fixed &lt;&lt; std::setprecision(2)</code>.',
                ],
                'solution' => '#include <algorithm>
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

        if (typ == \'e\') {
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
        std::cout << osoba->imie() << ": " << osoba->pensja() << \'\\n\';
    }
    std::cout << "suma: " << suma << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Three employees',
                        'mode' => 'output',
                        'stdin' => '3
e Ala 4000
g Tomek 35 60
e Marta 4800
',
                        'expect' => 'Marta: 4800.00
Ala: 4000.00
Tomek: 2100.00
suma: 10900.00',
                    ],
                    [
                        'name' => 'Equal pay',
                        'mode' => 'output',
                        'stdin' => '3
e Ola 3000
g Jan 60 50
e Ewa 3000
',
                        'expect' => 'Ola: 3000.00
Jan: 3000.00
Ewa: 3000.00
suma: 9000.00',
                    ],
                    [
                        'name' => 'One hourly employee',
                        'mode' => 'output',
                        'stdin' => '1
g Kuba 25 40
',
                        'expect' => 'Kuba: 1000.00
suma: 1000.00',
                    ],
                    [
                        'name' => 'Uses a purely virtual method',
                        'mode' => 'source',
                        'pattern' => '~virtual\\s+double\\s+pensja\\s*\\(\\s*\\)\\s*const\\s*=\\s*0~',
                        'message' => 'The employee is to have a purely virtual method salary().',
                    ],
                    [
                        'name' => 'Sort by salary',
                        'mode' => 'source',
                        'pattern' => '~std::(?:stable_)?sort\\s*\\(~',
                        'message' => 'Sort employees using the std::sort or std::stable_sort algorithm.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
    ],
];
