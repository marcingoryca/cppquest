<?php

declare(strict_types=1);

return [
    'id' => 'pamiec',
    'title' => 'Memory and pointers',
    'subtitle' => 'Addresses, heap and smart pointers',
    'description' => 'Understand where data lives, the difference between a stack and a heap, and how to safely manage memory with unique_ptr and shared_ptr.',
    'outcome' => 'You will consciously use pointers, allocate dynamic memory, and choose smart pointers instead of manual delete.',
    'level' => 'Intermediate',
    'color' => '#a78bfa',
    'icon' => 'cpu',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'wskazniki',
            'title' => 'Pointers',
            'summary' => 'Variable address, dereference and data modification by pointer.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Get the address of a variable using the & operator',
                'Refer to a value by *',
                'Change data in a function via a pointer',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A pointer stores the <strong>address </strong> of another object. The <code>&amp; </code> operator takes an address, and <code>*</code> (dereference) gives access to the value at that address. A pointer can be empty (<code>nullptr </code>) — and this is its main difference from a reference, which always points to an existing object.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Address and dereference',
                    'code' => '#include <iostream>

int main() {
    int wartosc = 42;
    int* wskaznik = &wartosc;   // address of variable value

    std::cout << *wskaznik << \'\\n\';   // 42

    *wskaznik = 100;                  // change by pointer
    std::cout << wartosc << \'\\n\';     // 100

    int* pusty = nullptr;
    if (pusty == nullptr) {
        std::cout << "wskaźnik jest pusty\\n";
    }
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'The <code>int*</code> type is read as a "pointer to an int".',
                        '<code>nullptr </code> is a safe way to indicate that an object is missing — do not use <code>NULL </code> or <code>0 </code>.',
                        'Never dereference an empty pointer — this is undefined behavior and usually crashes.',
                        'The pointer can be moved around the array: <code>++wskaznik </code> moves to the next element.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'When is a pointer and when is it a reference?',
                    'html' => 'If a parameter must exist, use a reference. If "no value" is the correct state or you are working with an array or dynamic memory, the pointer will be natural. In modern C++, raw pointers are mainly used for observations, and you pass ownership to smart pointers.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Convert the values of two numbers by pointers.',
                'instructions' => '<p>Define the function:</p><pre class="inline-output">void zamien(int* a, int* b); </pre><p>Load two integers, call the function with variable addresses and print:</p><pre class="inline-output">po zamianie: 8 3 </pre><p>For input <code>3 8 </code> the result is <code>8 3 </code>. Use dereferences in the function, not <code>std::swap </code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '3 8',
                'starterCode' => '#include <iostream>

// Define replacement function

int main() {
    int a;
    int b;
    std::cin >> a >> b;

    // Call replace(&a, &b)

    std::cout << "po zamianie: " << a << \' \' << b << \'\\n\';
    return 0;
}',
                'hints' => [
                    'Save the temporary value: <code>int tmp = *a; </code>.',
                    'Then <code>*a = *b; </code> and <code>*b = tmp; </code>.',
                ],
                'solution' => '#include <iostream>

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

    std::cout << "po zamianie: " << a << \' \' << b << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => '3 and 8',
                        'mode' => 'output',
                        'stdin' => '3 8
',
                        'expect' => 'po zamianie: 8 3',
                    ],
                    [
                        'name' => 'Negative numbers',
                        'mode' => 'output',
                        'stdin' => '-5 12
',
                        'expect' => 'po zamianie: 12 -5',
                    ],
                    [
                        'name' => 'Equal values',
                        'mode' => 'output',
                        'stdin' => '4 4
',
                        'expect' => 'po zamianie: 4 4',
                    ],
                    [
                        'name' => 'Accepts pointers',
                        'mode' => 'source',
                        'pattern' => '~void\\s+zamien\\s*\\(\\s*int\\s*\\*\\s*a\\s*,\\s*int\\s*\\*\\s*b~',
                        'message' => 'The replace function must accept two int* pointers.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'tablice-dynamiczne',
            'title' => 'Dynamic memory',
            'summary' => 'new[], delete[] and arrays of size known at runtime.',
            'minutes' => 17,
            'xp' => 35,
            'objectives' => [
                'Allocate an array using new[]',
                'Free memory by delete[]',
                'Avoid leaks and double release',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The size of a regular array must be known at compile time. When the number of elements is determined by the data, you allocate memory on the heap using the <code>new[]</code> operator. Each <code>new[]</code> must have exactly one corresponding <code>delete[]</code> — otherwise the program leaks memory.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Dynamic array',
                    'code' => '#include <iostream>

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
    std::cout << "suma: " << suma << \'\\n\';

    delete[] dane;
    dane = nullptr;
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>new int[n]</code> reserves space for <code>n </code> integers.',
                        '<code>delete[]</code> (with square brackets) frees the entire array. Mixing <code>delete </code> and <code>delete[]</code> is an error.',
                        'After freeing, set the pointer to <code>nullptr </code> — accidental re-dereference will then be easier to detect.',
                        'In practice, use <code>std::vector </code> instead of <code>new[]</code> — it manages the memory and size itself.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Exception and leakage',
                    'html' => 'If an exception is thrown between <code>new[]</code> and <code>delete[]</code>, memory may never be freed. This is why standard containers and smart pointers are the default choice — they free up resources in the destructor.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Calculate the sum and maximum of a dynamic array.',
                'instructions' => '<p>Load <code>n </code> (1 ≤ n ≤ 1000), then <code>n </code> numbers. Allocate the array with <code>new int[n]</code>, load the data and print:</p><pre class="inline-output">suma: 42
max: 25 </pre><p>Finally, free the memory with <code>delete[]</code>. The task is about explicit allocation — do not use <code>std::vector </code>.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '3
10 25 7',
                'starterCode' => '#include <iostream>

int main() {
    int n;
    std::cin >> n;

    // Allocate a dynamic array

    // Load data, calculate sum and maximum

    // Free up memory

    return 0;
}',
                'hints' => [
                    'Allocation: <code>int* dane = new int[n]; </code>.',
                    'After calculation: <code>delete[] dane; </code>.',
                ],
                'solution' => '#include <iostream>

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

    std::cout << "suma: " << suma << \'\\n\';
    std::cout << "max: " << max << \'\\n\';

    delete[] dane;
    dane = nullptr;
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Three numbers',
                        'mode' => 'output',
                        'stdin' => '3
10 25 7
',
                        'expect' => 'suma: 42
max: 25',
                    ],
                    [
                        'name' => 'One number',
                        'mode' => 'output',
                        'stdin' => '1
-4
',
                        'expect' => 'suma: -4
max: -4',
                    ],
                    [
                        'name' => 'Negative numbers',
                        'mode' => 'output',
                        'stdin' => '4
-8 -2 -11 -5
',
                        'expect' => 'suma: -26
max: -2',
                    ],
                    [
                        'name' => 'Allocates and frees an array',
                        'mode' => 'source',
                        'pattern' => '~new\\s+int\\s*\\[\\s*n\\s*\\]~',
                        'message' => 'Allocate an array with new int[n].',
                    ],
                    [
                        'name' => 'Frees memory',
                        'mode' => 'source',
                        'pattern' => '~delete\\s*\\[\\s*\\]~',
                        'message' => 'Free the array with delete[].',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'unique-ptr',
            'title' => 'std::unique_ptr',
            'summary' => 'Exclusive ownership, transferability and no leakage.',
            'minutes' => 17,
            'xp' => 35,
            'objectives' => [
                'Create unique_ptr instead of raw new',
                'Transfer ownership via std::move',
                'Understand why unique_ptr cannot be copied',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>std::unique_ptr&lt;T&gt; </code> is a smart pointer with <strong>exclusive </strong> property. When it goes out of scope, it automatically releases the object. It cannot be copied — only moved via <code>std::move </code>. This allows the compiler to ensure that each <code>new </code> has exactly one owner.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Ownership and transfer',
                    'code' => '#include <iostream>
#include <memory>
#include <string>

int main() {
    std::unique_ptr<std::string> tekst(new std::string("CppQuest"));

    std::cout << *tekst << \'\\n\';

    std::unique_ptr<std::string> inny = std::move(tekst);

    std::cout << (tekst == nullptr ? "pusty" : "zajęty") << \'\\n\';
    std::cout << *inny << \'\\n\';
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'You access the object via <code>*ptr </code> or <code>ptr-&gt;pole </code>.',
                        'After <code>std::move </code>, the source becomes empty (<code>nullptr </code>).',
                        '<code>std::unique_ptr&lt;T&gt; </code> can be passed to a function via <code>std::move </code> if the function takes ownership.',
                        'There is no <code>std::make_unique </code> in C++11 (it was added in C++14) — use <code>std::unique_ptr&lt;T&gt;(new T(...))</code>.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Default selection for polymorphism',
                    'html' => '<code>std::vector&lt;std::unique_ptr&lt;Baza&gt;&gt; </code> is the standard way of holding derived objects. The vector holds pointers, and the destructor of each <code>unique_ptr </code> will invoke the object\'s virtual destructor.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Create a unique_ptr, print the value and transfer ownership.',
                'instructions' => '<p>Load integer <code>n </code>. Create <code>std::unique_ptr&lt;int&gt; </code> holding <code>n </code> (via <code>new int(n)</code>). Print:</p><pre class="inline-output">wartosc: 10
podwojona: 20
po przeniesieniu pusty: tak </pre><p>After printing the value and doubling, move the pointer to the second variable with <code>std::move </code> and then check if the first pointer is empty.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '5',
                'starterCode' => '#include <iostream>
#include <memory>

int main() {
    int n;
    std::cin >> n;

    // Create unique_ptr<int> with value n

    // Print the value and doubling

    // Transfer ownership and check the first pointer

    return 0;
}',
                'hints' => [
                    'Creating: <code>std::unique_ptr&lt;int&gt; liczba(new int(n)); </code>.',
                    'Moving: <code>std::unique_ptr&lt;int&gt; kopia = std::move(liczba); </code>.',
                ],
                'solution' => '#include <iostream>
#include <memory>

int main() {
    int n;
    std::cin >> n;

    std::unique_ptr<int> liczba(new int(n));

    std::cout << "wartosc: " << *liczba << \'\\n\';
    std::cout << "podwojona: " << (*liczba * 2) << \'\\n\';

    std::unique_ptr<int> kopia = std::move(liczba);

    std::cout << "po przeniesieniu pusty: " << (liczba == nullptr ? "tak" : "nie") << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Value 5',
                        'mode' => 'output',
                        'stdin' => '5
',
                        'expect' => 'wartosc: 5
podwojona: 10
po przeniesieniu pusty: tak',
                    ],
                    [
                        'name' => 'Negative value',
                        'mode' => 'output',
                        'stdin' => '-7
',
                        'expect' => 'wartosc: -7
podwojona: -14
po przeniesieniu pusty: tak',
                    ],
                    [
                        'name' => 'Uses std::unique_ptr',
                        'mode' => 'source',
                        'pattern' => '~std::unique_ptr\\s*<\\s*int\\s*>~',
                        'message' => 'Use std::unique_ptr<int>.',
                    ],
                    [
                        'name' => 'Moves via std::move',
                        'mode' => 'source',
                        'pattern' => '~std::move\\s*\\(\\s*liczba\\s*\\)~',
                        'message' => 'Move ownership via std::move(number).',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'shared-ptr',
            'title' => 'std::shared_ptr',
            'summary' => 'Shared ownership and reference counter.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Create shared_ptr via std::make_shared',
                'Copy the pointer and watch use_count',
                'Understand when an object is released',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>std::shared_ptr&lt;T&gt; </code> allows multiple owners to share an object. Each copy increments the reference counter (<code>use_count </code>) and each destructor decrements it. The object is released when the counter drops to zero.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Common property',
                    'code' => '#include <iostream>
#include <memory>

struct Licznik {
    int wartosc = 0;
};

int main() {
    std::shared_ptr<Licznik> pierwszy = std::make_shared<Licznik>();
    std::cout << pierwszy.use_count() << \'\\n\';   // 1

    {
        std::shared_ptr<Licznik> drugi = pierwszy;
        pierwszy->wartosc = 7;
        std::cout << drugi.use_count() << \'\\n\';  // 2
        std::cout << drugi->wartosc << \'\\n\';     // 7
    }

    std::cout << pierwszy.use_count() << \'\\n\';   // 1
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::make_shared&lt;T&gt;()</code> creates an object and a pointer in one allocation — more efficient than separate <code>new </code>.',
                        '<code>use_count()</code> returns the number of owners. This is a diagnostic value, do not drive it with business logic.',
                        'Copying <code>shared_ptr </code> is allowed and increments the counter; the transfer does not change the number of owners.',
                        '<code>shared_ptr </code> cycles (A holds B, B holds A) leak — for one side use <code>std::weak_ptr </code>.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'unique_ptr or shared_ptr?',
                    'html' => 'Default to <code>unique_ptr </code> — it\'s lighter and makes it clear who owns it. Use <code>shared_ptr </code> only when the property is truly shared (e.g. an object shared by several components).',
                ],
            ],
            'exercise' => [
                'prompt' => 'Check shared_ptr reference counter and shared value.',
                'instructions' => '<p>Define the <code>Licznik </code> structure with the <code>int wartosc </code> field. Create <code>std::shared_ptr&lt;Licznik&gt; </code> by <code>std::make_shared </code>. Print:</p><pre class="inline-output">na poczatku: 1
po kopii: 2
wartosc: 10
po usunieciu kopii: 1 </pre><p>Set <code>wartosc </code> to the loaded number, create a copy in a separate block <code>{ }</code> and print the reference counter before and after the end of the block.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '10',
                'starterCode' => '#include <iostream>
#include <memory>

struct Licznik {
    int wartosc = 0;
};

int main() {
    int n;
    std::cin >> n;

    // Create shared_ptr<Counter>

    // Print use_count, value and use_count again

    return 0;
}',
                'hints' => [
                    'Creating: <code>std::shared_ptr&lt;Licznik&gt; pierwszy = std::make_shared&lt;Licznik&gt;(); </code>.',
                    'Create a copy in braces <code>{ std::shared_ptr&lt;Licznik&gt; drugi = pierwszy; ... }</code> so that it disappears after the block.',
                ],
                'solution' => '#include <iostream>
#include <memory>

struct Licznik {
    int wartosc = 0;
};

int main() {
    int n;
    std::cin >> n;

    std::shared_ptr<Licznik> pierwszy = std::make_shared<Licznik>();
    std::cout << "na poczatku: " << pierwszy.use_count() << \'\\n\';

    {
        std::shared_ptr<Licznik> drugi = pierwszy;
        pierwszy->wartosc = n;

        std::cout << "po kopii: " << pierwszy.use_count() << \'\\n\';
        std::cout << "wartosc: " << pierwszy->wartosc << \'\\n\';
    }

    std::cout << "po usunieciu kopii: " << pierwszy.use_count() << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Value 10',
                        'mode' => 'output',
                        'stdin' => '10
',
                        'expect' => 'na poczatku: 1
po kopii: 2
wartosc: 10
po usunieciu kopii: 1',
                    ],
                    [
                        'name' => 'Value 0',
                        'mode' => 'output',
                        'stdin' => '0
',
                        'expect' => 'na poczatku: 1
po kopii: 2
wartosc: 0
po usunieciu kopii: 1',
                    ],
                    [
                        'name' => 'Uses make_shared',
                        'mode' => 'source',
                        'pattern' => '~std::make_shared\\s*<\\s*Licznik\\s*>~',
                        'message' => 'Create an object via std::make_shared<Counter>().',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'const-bezpieczenstwo',
            'title' => 'const and security',
            'summary' => 'const references, constant methods and data protection.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Pass large data by const reference',
                'Mark methods that do not change the object',
                'Avoid unnecessary copies',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>const </code> is a promise that a given value will not change. In parameters, <code>const std::vector&lt;int&gt;&amp; </code> means: "do not copy or modify". The compiler will enforce this agreement, and the reader immediately knows that the function only reads data.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Secure access to your collection',
                    'code' => '#include <iostream>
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

    std::cout << suma(liczby) << \'\\n\';

    const std::vector<int> stale{10, 20};
    std::cout << suma(stale) << \'\\n\';
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>const std::vector&lt;int&gt;&amp; </code> will take both a vector and a temporary list of values.',
                        'The <code>int size() const </code> method cannot modify object fields.',
                        '<code>const int*</code> is a pointer to a constant value; <code>int* const </code> is a constant pointer to a modifiable value.',
                        'Marking methods as <code>const </code> allows them to be called on constant objects.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'const_cast is a last resort',
                    'html' => 'Casting <code>const_cast </code> removes <code>const </code>, but if the object is actually constant, writing through such a pointer is undefined behavior. Take <code>const </code> seriously — it\'s a contract, not a decoration.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Count the average and the number of values above the average without copying the collection.',
                'instructions' => '<p>Define the function <code>double srednia(const std::vector&lt;int&gt;&amp; dane)</code>. Load <code>n </code> and <code>n </code> numbers, then print:</p><pre class="inline-output">srednia: 7.50
powyzej: 2 </pre><p>The average has two decimal places. "Above" means values <strong>strictly greater </strong> than the mean. Count the number in <code>main </code> based on the function result.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '4
5 10 6 9',
                'starterCode' => '#include <iostream>
#include <iomanip>
#include <vector>

// Define the average function

int main() {
    int n;
    std::cin >> n;

    std::vector<int> dane(n);
    for (int i = 0; i < n; ++i) {
        std::cin >> dane[i];
    }

    // List the mean and the number of values above the mean

    return 0;
}',
                'hints' => [
                    'The function should iterate over <code>const std::vector&lt;int&gt;&amp; dane </code> and return <code>double </code>.',
                    'Remember <code>static_cast&lt;double&gt;(suma) / dane.size()</code> to avoid splitting completely.',
                ],
                'solution' => '#include <iostream>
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

    std::cout << "srednia: " << std::fixed << std::setprecision(2) << sr << \'\\n\';
    std::cout << "powyzej: " << powyzej << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Four values',
                        'mode' => 'output',
                        'stdin' => '4
5 10 6 9
',
                        'expect' => 'srednia: 7.50
powyzej: 2',
                    ],
                    [
                        'name' => 'All equal',
                        'mode' => 'output',
                        'stdin' => '3
4 4 4
',
                        'expect' => 'srednia: 4.00
powyzej: 0',
                    ],
                    [
                        'name' => 'One value',
                        'mode' => 'output',
                        'stdin' => '1
13
',
                        'expect' => 'srednia: 13.00
powyzej: 0',
                    ],
                    [
                        'name' => 'Uses const references',
                        'mode' => 'source',
                        'pattern' => '~const\\s+std::vector\\s*<\\s*int\\s*>\\s*&\\s*dane~',
                        'message' => 'The average function should take const std::vector<int>&.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
    ],
];
