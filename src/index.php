<?php

declare(strict_types=1);

$pageTitle = 'CalcSpace';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101322">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="style.css">
    <script src="app.js" defer></script>
</head>
<body>
    <main class="shell">
        <header class="topbar">
            <a class="brand" href="/" aria-label="CalcSpace home">
                <span class="brand-mark" aria-hidden="true">∑</span>
                <span>
                    <strong>CalcSpace</strong>
                    <small>SMART CALCULATOR</small>
                </span>
            </a>
            <span class="status">Ready to calculate</span>
        </header>

        <section class="intro">
            <p class="eyebrow">A LITTLE MORE CLARITY</p>
            <h1>Numbers, <span>made simple.</span></h1>
            <p>A clean space for everyday calculations.</p>
        </section>

        <section class="workspace" aria-label="Calculator workspace">
            <div class="calculator panel">
                <div class="calc-heading">
                    <div>
                        <p class="section-kicker">YOUR WORKSPACE</p>
                        <h2>Calculator</h2>
                    </div>
                    <span class="mode-pill">Standard</span>
                </div>

                <div class="display" aria-live="polite" aria-atomic="true">
                    <div class="display-meta">
                        <span id="display-label">Ready when you are</span>
                    </div>
                    <div id="expression" class="expression"></div>
                    <div id="display-value" class="display-value">0</div>
                    <div id="error-message" class="error-message" role="alert"></div>
                </div>

                <div class="keypad" role="group" aria-label="Calculator keys">
                    <button class="key key-utility" data-action="clear" type="button">AC</button>
                    <button class="key key-utility" data-action="sign" type="button">+/−</button>
                    <button class="key key-utility" data-action="percent" type="button">%</button>
                    <button class="key key-operator" data-operator="divide" type="button">÷</button>

                    <button class="key" data-digit="7" type="button">7</button>
                    <button class="key" data-digit="8" type="button">8</button>
                    <button class="key" data-digit="9" type="button">9</button>
                    <button class="key key-operator" data-operator="multiply" type="button">×</button>

                    <button class="key" data-digit="4" type="button">4</button>
                    <button class="key" data-digit="5" type="button">5</button>
                    <button class="key" data-digit="6" type="button">6</button>
                    <button class="key key-operator" data-operator="subtract" type="button">−</button>

                    <button class="key" data-digit="1" type="button">1</button>
                    <button class="key" data-digit="2" type="button">2</button>
                    <button class="key" data-digit="3" type="button">3</button>
                    <button class="key key-operator" data-operator="add" type="button">+</button>

                    <button class="key key-utility" data-action="backspace" type="button">⌫</button>
                    <button class="key key-zero" data-digit="0" type="button">0</button>
                    <button class="key" data-action="decimal" type="button">.</button>
                    <button class="key key-equals" data-action="equals" type="button">=</button>
                </div>
            </div>

            <aside class="side-column">
                <section class="panel history-panel">
                    <div class="side-heading">
                        <h2>History</h2>
                        <button id="clear-history" class="text-button" type="button">
                            Clear
                        </button>
                    </div>
                    <div id="history-list" class="history-list">
                        <p id="history-empty">Your calculations will appear here.</p>
                    </div>
                </section>

                <section class="system-card">
                    <strong>Powered by PHP</strong>
                    <p>Calculations are processed by your PHP backend.</p>
                </section>
            </aside>
        </section>

        <footer>
            <span>© <?= date('Y') ?> CalcSpace</span>
            <span>Built for clarity</span>
        </footer>
    </main>
</body>
</html>
