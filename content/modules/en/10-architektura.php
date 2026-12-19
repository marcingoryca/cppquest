<?php

declare(strict_types=1);

return [
    'id' => 'architektura',
    'title' => 'Architecture and practice',
    'subtitle' => 'Interfaces, namespaces and patterns',
    'description' => 'Separate responsibilities, name spaces, inject dependencies, and solve problems with patterns from the standard library.',
    'outcome' => 'You will design a small system in layers, with testable interfaces and clear code organization.',
    'level' => 'Advanced',
    'color' => '#818cf8',
    'icon' => 'layers',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'solid-interfejsy',
            'title' => 'Interfaces and dependency injection',
            'summary' => 'Program to the interface, not to a specific implementation.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Separate business logic from I/O details',
                'Inject a dependency by reference into an interface',
                'Change the implementation without changing the website',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The dependency inversion principle says: a high-level module should not know low-level details. The logic service should not know whether the log goes to the console, to a file, or nowhere. All he needs is the <code>Logger </code> interface, and he gets a specific implementation from the outside.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Interface dependent service',
                    'code' => '#include <iostream>
#include <string>

class Logger {
public:
    virtual ~Logger() {}
    virtual void log(const std::string& tekst) = 0;
};

class ConsoleLogger : public Logger {
public:
    void log(const std::string& tekst) override {
        std::cout << "[LOG] " << tekst << \'\\n\';
    }
};

class NullLogger : public Logger {
public:
    void log(const std::string&) override {}
};

class Serwis {
public:
    explicit Serwis(Logger& logger) : logger_(logger) {}

    void wykonaj(int n) {
        logger_.log("start");
        for (int i = 1; i <= n; ++i) {
            logger_.log("krok " + std::to_string(i));
        }
        logger_.log("koniec");
    }

private:
    Logger& logger_;
};

int main() {
    ConsoleLogger konsola;
    Serwis serwis(konsola);
    serwis.wykonaj(2);
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>Serwis </code> depends on the <code>Logger </code> abstraction, not <code>ConsoleLogger </code>.',
                        'The dependency is passed in the constructor — this is dependency injection.',
                        '<code>NullLogger </code> is useful in tests: it allows you to disable logging without changing the website.',
                        'In C++11, <code>std::to_string </code> converts numbers to strings.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Testability',
                    'html' => 'Thanks to the interface, you can substitute <code>FakeLogger </code> in the test, which writes messages to a vector. You test the website without capturing the console and without depending on the file system.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Inject the logger into the website and switch implementations.',
                'instructions' => '<p>Define the interface <code>Logger </code> with a virtual destructor and a purely virtual method <code>log(const std::string&amp;)</code>. <code>ConsoleLogger </code> prints <code>[LOG] tekst </code> and <code>NullLogger </code> does nothing. The <code>Serwis </code> class accepts <code>Logger&amp; </code> and in the <code>wykonaj(int n)</code> method logs <code>start </code>, <code>krok 1 </code>…<code>krok n </code> and <code>koniec </code>.</p><p>Load the mode character (<code>c </code> — console, <code>n </code> — silent) and the number <code>n </code>. For <code>c </code> mode, print logs, for <code>n </code> — nothing.</p>',
                'filename' => 'main.cpp',
                'inputExample' => 'c 2',
                'starterCode' => '#include <iostream>
#include <string>

class Logger {
public:
    virtual ~Logger() {}
    virtual void log(const std::string& tekst) = 0;
};

class ConsoleLogger : public Logger {
public:
    void log(const std::string& tekst) override {
        // Output [LOG] text
    }
};

class NullLogger : public Logger {
public:
    void log(const std::string&) override {}
};

class Serwis {
public:
    explicit Serwis(Logger& logger) : logger_(logger) {}

    void wykonaj(int n) {
        // Log start, steps and end
    }

private:
    Logger& logger_;
};

int main() {
    char tryb;
    int n;
    std::cin >> tryb >> n;

    ConsoleLogger konsola;
    NullLogger cicho;

    if (tryb == \'c\') {
        Serwis serwis(konsola);
        serwis.wykonaj(n);
    } else {
        Serwis serwis(cicho);
        serwis.wykonaj(n);
    }

    return 0;
}',
                'hints' => [
                    'Interface: <code>virtual ~Logger() {}</code> and <code>virtual void log(const std::string&amp; tekst) = 0; </code>.',
                    'In the website, call <code>logger_.log("krok " + std::to_string(i)); </code>.',
                ],
                'solution' => '#include <iostream>
#include <string>

class Logger {
public:
    virtual ~Logger() {}
    virtual void log(const std::string& tekst) = 0;
};

class ConsoleLogger : public Logger {
public:
    void log(const std::string& tekst) override {
        std::cout << "[LOG] " << tekst << \'\\n\';
    }
};

class NullLogger : public Logger {
public:
    void log(const std::string&) override {}
};

class Serwis {
public:
    explicit Serwis(Logger& logger) : logger_(logger) {}

    void wykonaj(int n) {
        logger_.log("start");
        for (int i = 1; i <= n; ++i) {
            logger_.log("krok " + std::to_string(i));
        }
        logger_.log("koniec");
    }

private:
    Logger& logger_;
};

int main() {
    char tryb;
    int n;
    std::cin >> tryb >> n;

    ConsoleLogger konsola;
    NullLogger cicho;

    if (tryb == \'c\') {
        Serwis serwis(konsola);
        serwis.wykonaj(n);
    } else {
        Serwis serwis(cicho);
        serwis.wykonaj(n);
    }

    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Console mode',
                        'mode' => 'output',
                        'stdin' => 'c 2
',
                        'expect' => '[LOG] start
[LOG] krok 1
[LOG] krok 2
[LOG] koniec',
                    ],
                    [
                        'name' => 'Silent mode',
                        'mode' => 'output',
                        'stdin' => 'n 2
',
                        'expect' => '',
                    ],
                    [
                        'name' => 'Defines the Logger interface',
                        'mode' => 'source',
                        'pattern' => '~virtual\\s+void\\s+log\\s*\\(\\s*const\\s+std::string\\s*&\\s*\\w*\\s*\\)\\s*=\\s*0~',
                        'message' => 'The logger is supposed to have a purely virtual log method.',
                    ],
                    [
                        'name' => 'Injects Logger by reference',
                        'mode' => 'source',
                        'pattern' => '~explicit\\s+Serwis\\s*\\(\\s*Logger\\s*&\\s*logger\\s*\\)~',
                        'message' => 'The Service Constructor should accept Logger&.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'przestrzenie-nazw',
            'title' => 'Namespaces',
            'summary' => 'namespace, qualification and order in a larger project.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Group functions in a namespace',
                'Refer to them with a qualifier',
                'Avoid name collisions in large code',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The namespace (<code>namespace </code>) creates a scope for names. Thanks to it, the <code>matma::nwd </code> function does not conflict with <code>nwd </code> from another library. The standard library uses <code>std </code>; Your domain deserves its own space.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'namespace math',
                    'code' => '#include <iostream>

namespace matma {

int nwd(int a, int b) {
    while (b != 0) {
        int tmp = b;
        b = a % b;
        a = tmp;
    }
    return a;
}

int nww(int a, int b) {
    return a / nwd(a, b) * b;
}

}  // namespace math

int main() {
    std::cout << matma::nwd(12, 18) << \'\\n\';   // 6
    std::cout << matma::nww(4, 6) << \'\\n\';     // 12
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>matma::nwd </code> is a fully qualified name.',
                        'Within a space, functions see each other without a qualifier.',
                        '<code>using matma::nwd; </code> inserts one name into the current range.',
                        'Avoid <code>using namespace std; </code> in headers — it causes collisions for anyone using them.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Nesting and aliases',
                    'html' => 'In C++11, you write a nested space <code>namespace a { namespace b { ... } }</code>. Shortcut <code>namespace a::b </code> added in C++17. Alias <code>namespace mb = matma::b; </code> shortens long names without entering the entire space.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Define gwd and nww in the math namespace.',
                'instructions' => '<p>Create <code>namespace matma </code> with the <code>int nwd(int a, int b)</code> and <code>int nww(int a, int b)</code> functions. Load two integers and print:</p><pre class="inline-output">nwd: 6
nww: 36 </pre><p>For <code>12 </code> and <code>18 </code>. Use Euclid\'s algorithm and calculate <code>nww </code> as <code>a / nwd(a, b) * b </code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '12 18',
                'starterCode' => '#include <iostream>

namespace matma {

int nwd(int a, int b) {
    // Complete Euclid\'s algorithm
    return 0;
}

int nww(int a, int b) {
    // Complete
    return 0;
}

}

int main() {
    int a;
    int b;
    std::cin >> a >> b;

    std::cout << "nwd: " << matma::nwd(a, b) << \'\\n\';
    std::cout << "nww: " << matma::nww(a, b) << \'\\n\';
    return 0;
}',
                'hints' => [
                    'Euclid: until <code>b != 0 </code>, replace <code>a % b </code> and <code>b </code>.',
                    'Be careful with the order: first write <code>tmp = b </code>, then <code>b = a % b </code>, finally <code>a = tmp </code>.',
                ],
                'solution' => '#include <iostream>

namespace matma {

int nwd(int a, int b) {
    while (b != 0) {
        int tmp = b;
        b = a % b;
        a = tmp;
    }
    return a;
}

int nww(int a, int b) {
    return a / nwd(a, b) * b;
}

}

int main() {
    int a;
    int b;
    std::cin >> a >> b;

    std::cout << "nwd: " << matma::nwd(a, b) << \'\\n\';
    std::cout << "nww: " << matma::nww(a, b) << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => '12 and 18',
                        'mode' => 'output',
                        'stdin' => '12 18
',
                        'expect' => 'nwd: 6
nww: 36',
                    ],
                    [
                        'name' => 'Coprime numbers',
                        'mode' => 'output',
                        'stdin' => '7 5
',
                        'expect' => 'nwd: 1
nww: 35',
                    ],
                    [
                        'name' => 'Same number',
                        'mode' => 'output',
                        'stdin' => '9 9
',
                        'expect' => 'nwd: 9
nww: 9',
                    ],
                    [
                        'name' => 'Defines a namespace',
                        'mode' => 'source',
                        'pattern' => '~namespace\\s+matma~',
                        'message' => 'Create namespace math.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'strategia',
            'title' => 'Strategy pattern',
            'summary' => 'std::function and interchangeable algorithms.',
            'minutes' => 17,
            'xp' => 35,
            'objectives' => [
                'Store functions in std::function',
                'Select an algorithm while the program is running',
                'Avoid long if chains in logic',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The strategy is to extract a replaceable algorithm. In C++11, you don\'t need the entire class hierarchy for this — just <code>std::function </code>, which stores a lambda, function, or object with <code>operator()</code> with a compatible signature.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Calculation strategy',
                    'code' => '#include <functional>
#include <iostream>

int main() {
    std::function<int(int, int)> dzialanie;

    dzialanie = [](int a, int b) { return a + b; };
    std::cout << dzialanie(3, 4) << \'\\n\';   // 7

    dzialanie = [](int a, int b) { return a * b; };
    std::cout << dzialanie(3, 4) << \'\\n\';   // 12
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::function&lt;R(Args...)&gt; </code> describes the call signature.',
                        'Empty <code>std::function </code> throws <code>std::bad_function_call </code> when invoked.',
                        'Check <code>if (strategia)</code> before calling it.',
                        'The strategy hides the details of the algorithm behind a common interface — the rest of the code does not change.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'A switch strategy',
                    'html' => 'One <code>switch </code> strategy choice is fine. The problem starts when the same <code>switch </code> appears in five places. Then choose the strategy once and pass the ready function on.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Select action via std::function.',
                'instructions' => '<p>Define <code>std::function&lt;int(int, int)&gt; strategia </code>. Load the operation sign and two integers:</p><ul><li><code>a </code> — addition,</li><li><code>m </code> — multiplication,</li><li><code>x </code> — maximum.</li></ul><p>Print:</p><pre class="inline-output">wynik: 12 </pre><p>For <code>m 3 4 </code>. For an unknown operation, print <code>blad </code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => 'm 3 4',
                'starterCode' => '#include <functional>
#include <iostream>

int main() {
    char operacja;
    int a;
    int b;
    std::cin >> operacja >> a >> b;

    std::function<int(int, int)> strategia;

    // Assign the appropriate lambda

    if (!strategia) {
        std::cout << "blad\\n";
    } else {
        std::cout << "wynik: " << strategia(a, b) << \'\\n\';
    }

    return 0;
}',
                'hints' => [
                    'Adding: <code>strategia = [](int x, int y) { return x + y; }; </code>.',
                    'Maximum: <code>return x &gt; y ? x : y; </code>.',
                ],
                'solution' => '#include <functional>
#include <iostream>

int main() {
    char operacja;
    int a;
    int b;
    std::cin >> operacja >> a >> b;

    std::function<int(int, int)> strategia;

    if (operacja == \'a\') {
        strategia = [](int x, int y) { return x + y; };
    } else if (operacja == \'m\') {
        strategia = [](int x, int y) { return x * y; };
    } else if (operacja == \'x\') {
        strategia = [](int x, int y) { return x > y ? x : y; };
    }

    if (!strategia) {
        std::cout << "blad\\n";
    } else {
        std::cout << "wynik: " << strategia(a, b) << \'\\n\';
    }

    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Multiplication',
                        'mode' => 'output',
                        'stdin' => 'm 3 4
',
                        'expect' => 'wynik: 12',
                    ],
                    [
                        'name' => 'Adding',
                        'mode' => 'output',
                        'stdin' => 'a -5 8
',
                        'expect' => 'wynik: 3',
                    ],
                    [
                        'name' => 'Maximum',
                        'mode' => 'output',
                        'stdin' => 'x 9 2
',
                        'expect' => 'wynik: 9',
                    ],
                    [
                        'name' => 'Unknown operation',
                        'mode' => 'output',
                        'stdin' => 'z 1 2
',
                        'expect' => 'blad',
                    ],
                    [
                        'name' => 'Uses std::function',
                        'mode' => 'source',
                        'pattern' => '~std::function\\s*<\\s*int\\s*\\(\\s*int\\s*,\\s*int\\s*\\)\\s*>~',
                        'message' => 'Use std::function<int(int, int)> as a strategy.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'projekt-analiza-tekstu',
            'title' => 'Project: text analysis',
            'summary' => 'Map, structure, sorting and frequency report.',
            'minutes' => 20,
            'xp' => 50,
            'objectives' => [
                'Combine map, vector and sorting into one program',
                'Sort by two criteria in one comparator',
                'Format the report in a stable, predictable way',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The final project combines everything: streams, map, pair vector, lambda sorting and careful formatting. You will build a word frequency report — exactly the same pattern works in log analysis, search and statistics.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Report skeleton',
                    'code' => '#include <algorithm>
#include <iostream>
#include <map>
#include <string>
#include <vector>

int main() {
    std::map<std::string, int> liczniki;
    std::string slowo;
    int wszystkie = 0;

    while (std::cin >> slowo) {
        ++liczniki[slowo];
        ++wszystkie;
    }

    std::vector<std::pair<std::string, int>> wpisy(liczniki.begin(), liczniki.end());

    std::sort(wpisy.begin(), wpisy.end(),
        [](const std::pair<std::string, int>& a, const std::pair<std::string, int>& b) {
            if (a.second != b.second) return a.second > b.second;
            return a.first < b.first;
        });

    std::cout << "slowa: " << wszystkie << \'\\n\';
    std::cout << "unikalne: " << wpisy.size() << \'\\n\';
    for (const auto& wpis : wpisy) {
        std::cout << wpis.first << ": " << wpis.second << \'\\n\';
    }
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'The <code>vector(begin, end)</code> constructor copies the map to a pair vector.',
                        'The comparator first compares the frequency in descending order, then the word in ascending order.',
                        '<code>std::pair </code> provides the <code>first </code> and <code>second </code> fields.',
                        'The report is deterministic — the order does not depend on the insertion order.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Why not sort the map?',
                    'html' => '<code>std::map </code> is always sorted by key. When you need a different order, copy the data into a vector and sort it with your chosen comparator. This is the standard "map to count, vector to report" pattern.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Build a word frequency report.',
                'instructions' => '<p>Load words until the end of the data. Count the occurrences and write a report:</p><pre class="inline-output">slowa: 5
unikalne: 3
cpp: 2
sie: 2
ucze: 1 </pre><p>First the total number of words, then the number of unique words. Each word on a separate line, sorted descending by the number of occurrences, and in the case of a tie, ascending alphabetically.</p>',
                'filename' => 'main.cpp',
                'inputExample' => 'I\'m learning cpp cpp August',
                'starterCode' => '#include <algorithm>
#include <iostream>
#include <map>
#include <string>
#include <vector>

int main() {
    std::map<std::string, int> liczniki;

    // Load words and count

    // Build vector, sort and report

    return 0;
}',
                'hints' => [
                    'Load via <code>while (std::cin &gt;&gt; slowo)</code> and count in the map.',
                    'Create the pair vector with <code>std::vector&lt;std::pair&lt;std::string, int&gt;&gt; wpisy(liczniki.begin(), liczniki.end()); </code>.',
                    'In the comparator, first compare <code>second </code>, then <code>first </code>.',
                ],
                'solution' => '#include <algorithm>
#include <iostream>
#include <map>
#include <string>
#include <vector>

int main() {
    std::map<std::string, int> liczniki;
    std::string slowo;
    int wszystkie = 0;

    while (std::cin >> slowo) {
        ++liczniki[slowo];
        ++wszystkie;
    }

    std::vector<std::pair<std::string, int>> wpisy(liczniki.begin(), liczniki.end());

    std::sort(wpisy.begin(), wpisy.end(),
        [](const std::pair<std::string, int>& a, const std::pair<std::string, int>& b) {
            if (a.second != b.second) {
                return a.second > b.second;
            }
            return a.first < b.first;
        });

    std::cout << "slowa: " << wszystkie << \'\\n\';
    std::cout << "unikalne: " << wpisy.size() << \'\\n\';
    for (const auto& wpis : wpisy) {
        std::cout << wpis.first << ": " << wpis.second << \'\\n\';
    }
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Rate tie',
                        'mode' => 'output',
                        'stdin' => 'ucze sie cpp cpp sie
',
                        'expect' => 'slowa: 5
unikalne: 3
cpp: 2
sie: 2
ucze: 1',
                    ],
                    [
                        'name' => 'One word',
                        'mode' => 'output',
                        'stdin' => 'cpp
',
                        'expect' => 'slowa: 1
unikalne: 1
cpp: 1',
                    ],
                    [
                        'name' => 'Many repetitions',
                        'mode' => 'output',
                        'stdin' => 'kot pies kot kot pies mysz
',
                        'expect' => 'slowa: 6
unikalne: 3
kot: 3
pies: 2
mysz: 1',
                    ],
                    [
                        'name' => 'Sorts using a comparator',
                        'mode' => 'source',
                        'pattern' => '~std::sort\\s*\\(~',
                        'message' => 'Sort the report by std::sort.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
    ],
];
