<?php

declare(strict_types=1);

return [
    'id' => 'obiekty',
    'title' => 'Object-oriented programming',
    'subtitle' => 'Classes, constructors and operators',
    'description' => 'Model concepts with classes: protect state, write constructors, overload operators, and control object copying.',
    'outcome' => 'You will design a class with invariants, a safe interface and proper resource management.',
    'level' => 'Intermediate',
    'color' => '#f472b6',
    'icon' => 'box',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'klasy-konstruktory',
            'title' => 'Classes and constructors',
            'summary' => 'Private fields, constructor and const methods.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Define a class with private fields',
                'Initialize state in the constructor',
                'Write const methods that compute derived properties',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The class combines data and operations. By default, its components are <strong>private </strong> — accessible only from within. The constructor establishes the correct initial state, and the public methods create a controlled interface. Methods marked with <code>const </code> do not change the object, so they can also be called on permanent instances.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Class Rectangle',
                    'code' => '#include <iostream>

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
    std::cout << p.pole() << \'\\n\';    // 12
    std::cout << p.obwod() << \'\\n\';   // 14
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'The initialization list <code>: szerokosc_(szerokosc)</code> initializes the fields before entering the constructor body.',
                        'The underscore at the end of the name (<code>szerokosc_</code>) is a convention for marking private fields.',
                        'The <code>const </code> method cannot modify fields — the compiler takes care of this.',
                        'Private fields are disabled with <code>main </code>: <code>p.szerokosc_</code> will not compile.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'The constructor is a guarantee',
                    'html' => 'A good constructor does not allow an object to be created in an incorrect state. If the width must be positive, check this in the constructor and throw an exception (or use the default value) — don\'t leave validation "for later".',
                ],
            ],
            'exercise' => [
                'prompt' => 'Build a Rectangle class with area and perimeter.',
                'instructions' => '<p>Define a class <code>Prostokat </code> with private fields <code>double szerokosc_</code> and <code>double wysokosc_</code>, a constructor that takes dimensions, and methods <code>const </code>: <code>pole()</code> and <code>obwod()</code>. Load two numbers and print:</p><pre class="inline-output">pole: 12.00
obwod: 14.00 </pre><p>Enter the results with two decimal places.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '3 4',
                'starterCode' => '#include <iostream>
#include <iomanip>

class Prostokat {
public:
    Prostokat(double szerokosc, double wysokosc) {
        // Record the dimensions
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

    // Write the area and perimeter

    return 0;
}',
                'hints' => [
                    'In the constructor, assign <code>szerokosc_ = szerokosc; </code> and <code>wysokosc_ = wysokosc; </code> (or use an initialization list).',
                    'The field is <code>szerokosc_ * wysokosc_</code>, the circuit is <code>2 * (szerokosc_ + wysokosc_)</code>.',
                ],
                'solution' => '#include <iostream>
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
    std::cout << "pole: " << p.pole() << \'\\n\';
    std::cout << "obwod: " << p.obwod() << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => '3 × 4',
                        'mode' => 'output',
                        'stdin' => '3 4
',
                        'expect' => 'pole: 12.00
obwod: 14.00',
                    ],
                    [
                        'name' => '2.5 × 2',
                        'mode' => 'output',
                        'stdin' => '2.5 2
',
                        'expect' => 'pole: 5.00
obwod: 9.00',
                    ],
                    [
                        'name' => 'Methods are const',
                        'mode' => 'source',
                        'pattern' => '~double\\s+pole\\s*\\(\\s*\\)\\s*const~',
                        'message' => 'The field() method must be marked const.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'hermetyzacja',
            'title' => 'Encapsulation and invariants',
            'summary' => 'Private state, operation validation, and object consistency.',
            'minutes' => 17,
            'xp' => 35,
            'objectives' => [
                'Hide status behind private fields',
                'Enforce business rules in methods',
                'Reject invalid operations without breaking the object',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Encapsulation is not just about private fields. The idea is that <strong>every public operation </strong> leaves the object in the correct state. A bank account cannot have a negative balance if this is the class invariant — the <code>wyplac </code> method must refuse rather than silently break the rule.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Validated account',
                    'code' => '#include <iostream>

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
    std::cout << konto.saldo() << \'\\n\';   // 70
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>explicit </code> blocks accidental conversion of a number to an account.',
                        'Methods return <code>bool </code> — indicates whether the operation was successful.',
                        'Getter <code>saldo()</code> is <code>const </code> and does not allow writing the field directly.',
                        'The "balance ≥ 0" invariant is checked in one place, not in every call.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Getter is not an invitation to modify',
                    'html' => 'Returning <code>double </code> by value is safe. If the method returned a reference to the field, the user could change it without validation. Return copies or <code>const&amp; </code> — never a modifiable reference to the inside.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Implement an account with deposits and withdrawals.',
                'instructions' => '<p>Define a class <code>Konto </code> with a private balance, constructor and methods <code>wplac(double)</code> and <code>wyplac(double)</code>. Both operations only accept positive amounts; withdrawals greater than the balance are to be declined. Load <code>n </code> of operations in the format:</p><pre class="inline-output">w 100
y 30
y 500
w 20 </pre><p><code>w </code> means deposit, <code>y </code> means withdrawal. Finally, print:</p><pre class="inline-output">saldo: 90.00
odrzucone: 1 </pre><p>Count the number of rejected operations based on the values returned by the methods.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '4
on the 100th
y 30
y 500
in the 20th',
                'starterCode' => '#include <iostream>
#include <iomanip>

class Konto {
public:
    explicit Konto(double saldo = 0.0) : saldo_(saldo) {}

    bool wplac(double kwota) {
        // Check the amount and increase the balance
        return false;
    }

    bool wyplac(double kwota) {
        // Check the amount and available balance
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
        if (typ == \'w\') {
            ok = konto.wplac(kwota);
        } else {
            ok = konto.wyplac(kwota);
        }
        if (!ok) {
            ++odrzucone;
        }
    }

    std::cout << std::fixed << std::setprecision(2);
    std::cout << "saldo: " << konto.saldo() << \'\\n\';
    std::cout << "odrzucone: " << odrzucone << \'\\n\';
    return 0;
}',
                'hints' => [
                    'In <code>wplac </code>, reject <code>kwota &lt;= 0 </code>, otherwise add the amount and return <code>true </code>.',
                    'In <code>wyplac </code> discard <code>kwota &lt;= 0 || kwota &gt; saldo_</code>.',
                ],
                'solution' => '#include <iostream>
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
        if (typ == \'w\') {
            ok = konto.wplac(kwota);
        } else {
            ok = konto.wyplac(kwota);
        }
        if (!ok) {
            ++odrzucone;
        }
    }

    std::cout << std::fixed << std::setprecision(2);
    std::cout << "saldo: " << konto.saldo() << \'\\n\';
    std::cout << "odrzucone: " << odrzucone << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Deposit and rejected withdrawal',
                        'mode' => 'output',
                        'stdin' => '4
w 100
y 30
y 500
w 20
',
                        'expect' => 'saldo: 90.00
odrzucone: 1',
                    ],
                    [
                        'name' => 'Only successful operations',
                        'mode' => 'output',
                        'stdin' => '3
w 50
w 25
y 75
',
                        'expect' => 'saldo: 0.00
odrzucone: 0',
                    ],
                    [
                        'name' => 'Negative amount and zero',
                        'mode' => 'output',
                        'stdin' => '3
w -10
y 0
w 5
',
                        'expect' => 'saldo: 5.00
odrzucone: 2',
                    ],
                    [
                        'name' => 'Has a private balance',
                        'mode' => 'source',
                        'pattern' => '~private\\s*:\\s*[\\s\\S]*?double\\s+saldo_~',
                        'message' => 'The balance_ field must be private.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'przeciazenie-operatorow',
            'title' => 'Operator overloading',
            'summary' => 'operator+, operator== and operator<<for its own type.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Define an arithmetic operator for the structure',
                'Compare objects using your own == operator',
                'Print an object using the overloaded <<operator',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'An operator is a function with a special name. Instead of <code>dodaj(a, b)</code> you can write <code>a + b </code> if you define <code>operator+</code>. For algebraic types (point, vector, matrix), overloads make the code read like mathematics.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Point: +, == and <<',
                    'code' => '#include <iostream>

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
    return out << \'(\' << p.x << ", " << p.y << \')\';
}

int main() {
    Punkt a{1, 2};
    Punkt b{3, 4};

    std::cout << a + b << \'\\n\';   // (4, 6)
    std::cout << (a == b ? "tak" : "nie") << \'\\n\';
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Binary operators take two arguments; for symmetry they are often free functions.',
                        '<code>std::ostream&amp; </code> returned by reference allows you to chain the entries.',
                        '<code>const&amp; </code> parameters avoid copies and do not allow modification of operands.',
                        'Don\'t overload operators in a counterintuitive way — <code>+</code> should add, not remove.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'When is an operator and when is a method?',
                    'html' => 'If the operation involves two equivalent objects, select the free function (<code>operator+</code>). If it modifies the object on the left (<code>+=</code>), the method will be natural. Comparison and streaming operators are best defined as free functions.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Add two points and compare them using overloaded operators.',
                'instructions' => '<p>Define the structure <code>Punkt </code> with the fields <code>int x </code> and <code>int y </code> and operators:</p><ul><li><code>Punkt operator+(const Punkt&amp;, const Punkt&amp;)</code>,</li><li><code>bool operator==(const Punkt&amp;, const Punkt&amp;)</code>,</li><li><code>std::ostream&amp; operator&lt;&lt;(std::ostream&amp;, const Punkt&amp;)</code> printing the format <code>(x, y)</code>.</li></ul><p>Load the coordinates of two points and print:</p><pre class="inline-output">suma: (4, 6)
rowne: nie </pre>',
                'filename' => 'main.cpp',
                'inputExample' => '1 2 3 4',
                'starterCode' => '#include <iostream>

struct Punkt {
    int x;
    int y;
};

// Define operator+, operator== and operator<<

int main() {
    Punkt a;
    Punkt b;
    std::cin >> a.x >> a.y >> b.x >> b.y;

    // Print the sum and equality information

    return 0;
}',
                'hints' => [
                    'The sum is <code>Punkt{a.x + b.x, a.y + b.y}</code>.',
                    'Output: <code>out &lt;&lt; \'(\' &lt;&lt; p.x &lt;&lt; ", " &lt;&lt; p.y &lt;&lt; \')\'</code>.',
                ],
                'solution' => '#include <iostream>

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
    return out << \'(\' << p.x << ", " << p.y << \')\';
}

int main() {
    Punkt a;
    Punkt b;
    std::cin >> a.x >> a.y >> b.x >> b.y;

    std::cout << "suma: " << a + b << \'\\n\';
    std::cout << "rowne: " << (a == b ? "tak" : "nie") << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Various points',
                        'mode' => 'output',
                        'stdin' => '1 2 3 4
',
                        'expect' => 'suma: (4, 6)
rowne: nie',
                    ],
                    [
                        'name' => 'Identical points',
                        'mode' => 'output',
                        'stdin' => '2 -1 2 -1
',
                        'expect' => 'suma: (4, -2)
rowne: tak',
                    ],
                    [
                        'name' => 'Uses operator+',
                        'mode' => 'source',
                        'pattern' => '~Punkt\\s+operator\\s*\\+~',
                        'message' => 'Define operator+ for Point.',
                    ],
                    [
                        'name' => 'Overloads the<<operator',
                        'mode' => 'source',
                        'pattern' => '~operator\\s*<<\\s*\\(\\s*std::ostream~',
                        'message' => 'Define operator<<for std::ostream.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'skladowe-statyczne',
            'title' => 'Static components',
            'summary' => 'Shared class state and counter of created objects.',
            'minutes' => 15,
            'xp' => 35,
            'objectives' => [
                'Declare a static field of a class',
                'Define a static field outside the class',
                'Use a static method to read shared state',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The <code>static </code> member belongs to the entire class, not to a single object. All instances see the same value. This is a good place for an ID counter, configuration or cache. A static field must be defined outside the class — C++11 does not yet have <code>inline </code> for variables.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Instance counter',
                    'code' => '#include <iostream>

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

    std::cout << a.id() << b.id() << c.id() << \'\\n\';   // 123
    std::cout << Obiekt::utworzone() << \'\\n\';          // 3
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>static int licznik_; </code> in a class is just a declaration.',
                        '<code>int Obiekt::licznik_ = 0; </code> outside the class is definition and initialization.',
                        'A static method does not have access to <code>this </code> — it can only read static members.',
                        'The <code>id_</code> field is normal: each object has its own number.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Initialization order',
                    'html' => 'Static fields of various compilation units initialize in an unspecified order. Don\'t assume that a global object in one file will see a ready-made object in another file. In large projects, avoid global state or use a function that returns a static local value.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Give the objects subsequent IDs and count them.',
                'instructions' => '<p>Define a class <code>Element </code> with a private field <code>int id_</code> and a static counter. The constructor assigns a consecutive number (starting from 1). Add the <code>id() const </code> and static <code>utworzone()</code> methods. Load <code>n </code> and create <code>n </code> objects in the vector. List their IDs on one line and the number of objects created:</p><pre class="inline-output">identyfikatory: 1 2 3
utworzone: 3 </pre>',
                'filename' => 'main.cpp',
                'inputExample' => '3',
                'starterCode' => '#include <iostream>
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

    // Create n elements and print the IDs

    return 0;
}',
                'hints' => [
                    'In the constructor, use <code>id_(++licznik_)</code>.',
                    'Loop: <code>std::vector&lt;Element&gt; elementy(n); </code> creates <code>n </code> objects immediately.',
                ],
                'solution' => '#include <iostream>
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
        std::cout << \' \' << element.id();
    }
    std::cout << \'\\n\';
    std::cout << "utworzone: " << Element::utworzone() << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Three elements',
                        'mode' => 'output',
                        'stdin' => '3
',
                        'expect' => 'identyfikatory: 1 2 3
utworzone: 3',
                    ],
                    [
                        'name' => 'One item',
                        'mode' => 'output',
                        'stdin' => '1
',
                        'expect' => 'identyfikatory: 1
utworzone: 1',
                    ],
                    [
                        'name' => 'Five elements',
                        'mode' => 'output',
                        'stdin' => '5
',
                        'expect' => 'identyfikatory: 1 2 3 4 5
utworzone: 5',
                    ],
                    [
                        'name' => 'Defines a static field',
                        'mode' => 'source',
                        'pattern' => '~int\\s+Element::licznik_\\s*=\\s*0~',
                        'message' => 'Define a static field outside the class: int Element::counter_ = 0;',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'kopiowanie',
            'title' => 'Copy constructor',
            'summary' => 'Deep copy, destructor and the rule of three.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Write a copy constructor for a dynamic resource',
                'Free a resource in the destructor',
                'Understand the difference between shallow and deep copy',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Default copy copies fields. If the field is a pointer to dynamic memory, the two objects will point to the same buffer — and the destructors will free it twice. The solution is a <strong>copy constructor </strong> that allocates its own buffer and rewrites the data.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Deep copy',
                    'code' => '#include <iostream>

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

    std::cout << a.pobierz(0) << \' \' << b.pobierz(0) << \'\\n\';   // 7 9
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'The copy constructor has the signature <code>Bufor(const Bufor&amp; inny)</code>.',
                        'The new <code>new int[rozmiar]</code> allocation ensures object independence.',
                        'Without its own copy constructor, the pointer would be copied, not the data.',
                        'The destructor frees the buffer exactly once per object.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Rule of three',
                    'html' => 'If a class needs its own destructor, copy constructor, or assignment operator, it usually needs all three. In C++11 you can also explicitly disallow copying: <code>Bufor(const Bufor&amp;) = delete; </code>.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Implement a deep copy cache and show copy independence.',
                'instructions' => '<p>Define a class <code>Bufor </code> that stores an array <code>int </code> of a given size. Write a constructor, copy constructor and destructor. Load <code>n </code> and then <code>n </code> numbers into the first buffer. Create a copy, change the first element in the copy to the loaded value <code>nowy </code> and print:</p><pre class="inline-output">oryginal: 5
kopia: 9 </pre><p>Input: <code>3 </code>, numbers <code>5 6 7 </code>, then <code>9 </code>. You only print the first element of each buffer.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '3
5 6 7
9',
                'starterCode' => '#include <iostream>

class Bufor {
public:
    explicit Bufor(int rozmiar) : rozmiar_(rozmiar), dane_(new int[rozmiar]) {}

    // Write a copy constructor

    // Write a destructor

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

    // Make a copy, change the first element and print the results

    return 0;
}',
                'hints' => [
                    'Copy constructor: <code>Bufor(const Bufor&amp; inny) : rozmiar_(inny.rozmiar_), dane_(new int[inny.rozmiar_]) { ... }</code>.',
                    'Destructor: <code>~Bufor() { delete[] dane_; }</code>.',
                ],
                'solution' => '#include <iostream>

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

    std::cout << "oryginal: " << oryginal.pobierz(0) << \'\\n\';
    std::cout << "kopia: " << kopia.pobierz(0) << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'A copy independent of the original',
                        'mode' => 'output',
                        'stdin' => '3
5 6 7
9
',
                        'expect' => 'oryginal: 5
kopia: 9',
                    ],
                    [
                        'name' => 'One item',
                        'mode' => 'output',
                        'stdin' => '1
42
7
',
                        'expect' => 'oryginal: 42
kopia: 7',
                    ],
                    [
                        'name' => 'Defines a copy constructor',
                        'mode' => 'source',
                        'pattern' => '~Bufor\\s*\\(\\s*const\\s+Bufor\\s*&\\s*inny\\s*\\)~',
                        'message' => 'Define a constructor that copies Buffer(const Buffer& other).',
                    ],
                    [
                        'name' => 'Frees memory in the destructor',
                        'mode' => 'source',
                        'pattern' => '~delete\\s*\\[\\s*\\]\\s*dane_~',
                        'message' => 'The destructor should call delete[] data_.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
    ],
];
