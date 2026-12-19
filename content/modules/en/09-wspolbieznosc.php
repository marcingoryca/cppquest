<?php

declare(strict_types=1);

return [
    'id' => 'wspolbieznosc',
    'title' => 'Concurrency',
    'subtitle' => 'Threads, mutexes and asynchronous operations',
    'description' => 'Run multiple threads, protect shared data, and benefit from future results via std::future.',
    'outcome' => 'You will write safe parallel code and recognize data races.',
    'level' => 'Advanced',
    'color' => '#34d399',
    'icon' => 'cpu',
    'standard' => 'c++11',
    'lessons' => [
        [
            'id' => 'watki',
            'title' => 'std::thread',
            'summary' => 'Creating threads, lambda and waiting by join.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Run the function in a separate thread',
                'Pass data to thread via lambda with capture',
                'Ensure threads terminate by join',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A thread is an independent stream of execution within a process. <code>std::thread </code> takes a function or lambda and starts it immediately. The main program must wait for <code>join()</code> to terminate the threads or the thread destructor will terminate the process.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Two threads, two results',
                    'code' => '#include <iostream>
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
        std::cout << wartosc << \' \';
    }
    std::cout << \'\\n\';
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        'Lambda captures <code>i </code> by value — each thread gets its own index.',
                        '<code>&amp;dane </code> and <code>&amp;wyniki </code> are passed by reference so that threads write to shared collections.',
                        'Each thread writes to a different index — there is no race for the same data.',
                        '<code>join()</code> blocks until the thread exits.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Always join or disconnect',
                    'html' => 'If the <code>std::thread </code> object is destroyed without <code>join()</code> or <code>detach()</code>, the program will call <code>std::terminate </code>. In practice, you almost always want <code>join </code> — detach makes it difficult to control data lifetime.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Double the numbers in parallel, one thread per number.',
                'instructions' => '<p>Load <code>n </code> and <code>n </code> integers. For each number, run a separate <code>std::thread </code> which doubles the value in the vector. After <code>join </code> of all threads, print:</p><pre class="inline-output">podwojone: 2 4 6
suma: 12 </pre><p>For input <code>1 2 3 </code>. Each thread should modify a different element of the vector.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '3
1 2 3',
                'starterCode' => '#include <iostream>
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
    // Start one thread per item

    // Wait for all threads

    std::cout << "podwojone:";
    int suma = 0;
    for (int wartosc : dane) {
        std::cout << \' \' << wartosc;
        suma += wartosc;
    }
    std::cout << \'\\n\';
    std::cout << "suma: " << suma << \'\\n\';
    return 0;
}',
                'hints' => [
                    'Looping: <code>watki.emplace_back([&dane, i]() { dane[i] *= 2; }); </code>.',
                    'After the loop: <code>for (auto&amp; watek : watki) watek.join(); </code>.',
                ],
                'solution' => '#include <iostream>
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
        std::cout << \' \' << wartosc;
        suma += wartosc;
    }
    std::cout << \'\\n\';
    std::cout << "suma: " << suma << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Three numbers',
                        'mode' => 'output',
                        'stdin' => '3
1 2 3
',
                        'expect' => 'podwojone: 2 4 6
suma: 12',
                    ],
                    [
                        'name' => 'One number',
                        'mode' => 'output',
                        'stdin' => '1
7
',
                        'expect' => 'podwojone: 14
suma: 14',
                    ],
                    [
                        'name' => 'Negative numbers',
                        'mode' => 'output',
                        'stdin' => '3
-2 0 5
',
                        'expect' => 'podwojone: -4 0 10
suma: 6',
                    ],
                    [
                        'name' => 'Uses std::thread',
                        'mode' => 'source',
                        'pattern' => '~std::thread~',
                        'message' => 'Start threads via std::thread.',
                    ],
                    [
                        'name' => 'Joins threads',
                        'mode' => 'source',
                        'pattern' => '~\\.join\\s*\\(\\s*\\)~',
                        'message' => 'Wait for threads via join().',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'mutex',
            'title' => 'Mutex and racing',
            'summary' => 'Shared counter protection with std::mutex.',
            'minutes' => 18,
            'xp' => 40,
            'objectives' => [
                'Recognize a data race',
                'Protect critical section with std::lock_guard',
                'Understand why the result without a mutex is unpredictable',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'When two threads modify the same variable without synchronization, we have a <strong>data race </strong> — the result is undefined. <code>std::mutex </code> allows only one thread to enter the critical section at a time. <code>std::lock_guard </code> locks in the constructor and frees in the destructor, so the exception will not leave the mutex locked.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Safe counter',
                    'code' => '#include <iostream>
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

    std::cout << licznik << \'\\n\';   // 4000
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::lock_guard </code> is a RAII class — you can\'t forget about unlocking it.',
                        'Limit the scope of the lock to a minimum; holding a mutex during I/O kills parallelism.',
                        'Deadlock occurs when threads wait for each other — establish a fixed lock order.',
                        'Without a mutex, <code>++licznik </code> increment is not atomic: read, add, and write can be interleaved.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Atomics for simple counters',
                    'html' => 'For a single variable, <code>std::atomic&lt;int&gt; </code> is lighter than a mutex. A mutex is needed when you are protecting several variables or an atomic operation on a structure.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Count increments using mutex.',
                'instructions' => '<p>Run 4 threads. Each performs 1000 increments of the common counter <code>int </code>, protected by <code>std::mutex </code> and <code>std::lock_guard </code>. After <code>join </code>, print:</p><pre class="inline-output">licznik: 4000 </pre><p>The number of threads and increments is fixed — do not load data.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '(no input)',
                'starterCode' => '#include <iostream>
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
                // Increase counter safely
            }
        });
    }

    for (auto& watek : watki) {
        watek.join();
    }

    std::cout << "licznik: " << licznik << \'\\n\';
    return 0;
}',
                'hints' => [
                    'Inside the loop, create <code>std::lock_guard&lt;std::mutex&gt; straznik(blokada); </code>.',
                    'Only then perform <code>++licznik; </code> — the lock applies only to this operation.',
                ],
                'solution' => '#include <iostream>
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

    std::cout << "licznik: " << licznik << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'The counter is 4000',
                        'mode' => 'output',
                        'stdin' => '',
                        'expect' => 'licznik: 4000',
                    ],
                    [
                        'name' => 'Uses a mutex',
                        'mode' => 'source',
                        'pattern' => '~std::mutex~',
                        'message' => 'Declare std::mutex to protect the counter.',
                    ],
                    [
                        'name' => 'Uses lock_guard',
                        'mode' => 'source',
                        'pattern' => '~std::lock_guard\\s*<\\s*std::mutex\\s*>~',
                        'message' => 'Protect critical section with std::lock_guard<std::mutex>.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'async-future',
            'title' => 'std::async and future',
            'summary' => 'Asynchronous calculations and receiving the result.',
            'minutes' => 17,
            'xp' => 40,
            'objectives' => [
                'Run the task via std::async',
                'Receive the result via std::future::get',
                'Understand that get() waits for the task to complete',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>std::async </code> runs the function asynchronously and returns <code>std::future&lt;T&gt; </code> — a promise of future value. The call to <code>get()</code> waits for the result and returns it (or re-throws the exception from the task). This is a more convenient way than manually managing threads when you just need the result.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Asynchronous union',
                    'code' => '#include <future>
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

    // Other work can be done here.

    std::cout << "suma: " << wynik.get() << \'\\n\';   // 5050
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>std::launch::async </code> forces it to run in a separate thread.',
                        '<code>get()</code> can only be called once — future carries the result.',
                        'An exception thrown in the task will be thrown again in <code>get()</code>.',
                        'The future destructor waits for the task to complete if no result has been received.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'async is not automatic parallelism',
                    'html' => '<code>std::async </code> runs one task. To achieve parallelism, run several futures and receive the results later. Beware of too many threads — a thread pool or concurrency limit is sometimes better.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Calculate factorial asynchronously.',
                'instructions' => '<p>Load <code>n </code> (0 ≤ n ≤ 12). Run the factorial calculation with <code>std::async(std::launch::async, ...)</code> and print the result received from future:</p><pre class="inline-output">silnia: 120 </pre><p>Put the calculation in a lambda or a separate function.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '5',
                'starterCode' => '#include <future>
#include <iostream>

int main() {
    int n;
    std::cin >> n;

    // Run the calculation asynchronously

    long long wynik = 0;   // get result from future

    std::cout << "silnia: " << wynik << \'\\n\';
    return 0;
}',
                'hints' => [
                    'Pass the lambda with the argument: <code>std::async(std::launch::async, [n]() { ... })</code>.',
                    'Receive the result via <code>future.get()</code>.',
                ],
                'solution' => '#include <future>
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

    std::cout << "silnia: " << wynik << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'Factorial 5',
                        'mode' => 'output',
                        'stdin' => '5
',
                        'expect' => 'silnia: 120',
                    ],
                    [
                        'name' => 'Factorial 0',
                        'mode' => 'output',
                        'stdin' => '0
',
                        'expect' => 'silnia: 1',
                    ],
                    [
                        'name' => 'Factorial 12',
                        'mode' => 'output',
                        'stdin' => '12
',
                        'expect' => 'silnia: 479001600',
                    ],
                    [
                        'name' => 'Uses std::async',
                        'mode' => 'source',
                        'pattern' => '~std::async\\s*\\(\\s*std::launch::async~',
                        'message' => 'Run the task via std::async(std::launch::async, ...).',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
        [
            'id' => 'atomic',
            'title' => 'Atomic operations',
            'summary' => 'std::atomic and safe counters without mutex.',
            'minutes' => 16,
            'xp' => 35,
            'objectives' => [
                'Declare std::atomic<int>',
                'Perform atomic increment',
                'Compare the cost of atomik and mutex',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => '<code>std::atomic&lt;T&gt; </code> guarantees that the operation on the variable will be performed atomically. For a single counter, it is a lighter solution than a mutex: no lock, hardware atomic instructions. However, atomics do not replace mutex when you need to protect several related variables at the same time.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Atomic counter',
                    'code' => '#include <atomic>
#include <iostream>
#include <thread>
#include <vector>

int main() {
    std::atomic<int> licznik(0);

    std::vector<std::thread> watki;
    for (int i = 0; i < 4; ++i) {
        watki.emplace_back([&licznik]() {
            for (int j = 0; j < 1000; ++j) {
                ++licznik;   // atomic increment
            }
        });
    }

    for (auto& watek : watki) {
        watek.join();
    }

    std::cout << "licznik: " << licznik.load() << \'\\n\';   // 4000
}',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>++licznik </code> on atomic is equivalent to <code>fetch_add(1)</code>.',
                        '<code>load()</code> reads the value atomically; <code>store(x)</code> saves.',
                        '<code>std::atomic </code> cannot be copied or moved.',
                        'For types larger than the hardware type, atomicity may require an internal lock.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Atomic is not all about synchronization',
                    'html' => 'Two atoms updated separately do not form a coherent pair. If the invariant covers several values, you still need a mutex or transaction. Atomicity applies to a single operation, not the entire state.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Increase the atomic counter across four threads.',
                'instructions' => '<p>Use <code>std::atomic&lt;int&gt; </code> as counter. Run 4 threads, each doing 1000 increments. After <code>join </code> print:</p><pre class="inline-output">licznik: 4000 </pre><p>Don\'t use mutex — this task is about atomic operations.</p>',
                'filename' => 'main.cpp',
                'inputExample' => '(no input)',
                'starterCode' => '#include <atomic>
#include <iostream>
#include <thread>
#include <vector>

int main() {
    std::atomic<int> licznik(0);

    std::vector<std::thread> watki;
    for (int i = 0; i < 4; ++i) {
        watki.emplace_back([&licznik]() {
            for (int j = 0; j < 1000; ++j) {
                // Increment the counter atomically
            }
        });
    }

    for (auto& watek : watki) {
        watek.join();
    }

    std::cout << "licznik: " << licznik.load() << \'\\n\';
    return 0;
}',
                'hints' => [
                    'Just <code>++licznik; </code> — the operator is atomic.',
                    'Use <code>licznik.load()</code> to output.',
                ],
                'solution' => '#include <atomic>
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

    std::cout << "licznik: " << licznik.load() << \'\\n\';
    return 0;
}',
                'tests' => [
                    [
                        'name' => 'The counter is 4000',
                        'mode' => 'output',
                        'stdin' => '',
                        'expect' => 'licznik: 4000',
                    ],
                    [
                        'name' => 'Uses std::atomic',
                        'mode' => 'source',
                        'pattern' => '~std::atomic\\s*<\\s*int\\s*>~',
                        'message' => 'Declare the counter as std::atomic<int>.',
                    ],
                    [
                        'name' => 'Does not use a mutex',
                        'mode' => 'source',
                        'pattern' => '~^(?!.*std::mutex).*$~s',
                        'message' => 'Do not use std::mutex in this task.',
                    ],
                ],
            ],
            'standard' => 'c++11',
        ],
    ],
];
