<?php
declare(strict_types=1);
$pageTitle = 'CalcSpace';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="style.css">
    <script src="app.js" defer></script>
</head>
<body>
<main class="shell">
    <header class="topbar">
        <a class="brand" href="/" aria-label="CalcSpace home">
            <span class="brand-mark">∑</span>
            <strong>CalcSpace</strong>
        </a>
        <span class="status">Simple tools for everyday calculations</span>
    </header>

    <section class="intro">
        <h1>Welcome to CalcSpace</h1>
        <p>Choose a calculator and get your result in seconds.</p>
    </section>

    <section class="workspace">
        <div class="calculator panel">
            <div class="calc-heading">
                <div>
                    <h2>Choose your calculator</h2>
                    <p>Select one of the options below.</p>
                </div>
                <span class="mode-pill">Basic</span>
            </div>

            <nav class="mode-tabs" aria-label="Choose calculator">
                <button class="mode-tab active" type="button" data-mode="basic">Basic</button>
                <button class="mode-tab" type="button" data-mode="emi">EMI</button>
                <button class="mode-tab" type="button" data-mode="gst">GST</button>
                <button class="mode-tab" type="button" data-mode="discount">Discount</button>
            </nav>

            <div class="display" aria-live="polite">
                <span id="display-label">Ready when you are</span>
                <div id="expression" class="expression"></div>
                <div id="display-value" class="display-value">0</div>
                <div id="error-message" class="error-message" role="alert"></div>
            </div>

            <div id="basic-calculator" class="calculator-mode">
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

            <div id="business-calculators" class="calculator-mode" hidden>
                <form id="emi-form" class="business-form" data-operation="emi" hidden>
                    <h3>EMI Calculator</h3>
                    <p>Calculate your monthly loan instalment.</p>
                    <label>Loan amount (₹)
                        <input name="principal" type="number" min="1" step="0.01" placeholder="Example: 500000" required>
                    </label>
                    <label>Annual interest rate (%)
                        <input name="annualRate" type="number" min="0" step="0.01" placeholder="Example: 8.5" required>
                    </label>
                    <label>Loan tenure (years)
                        <input name="years" type="number" min="0.083333" max="100" step="0.01" placeholder="Example: 5" required>
                    </label>
                    <button class="calculate-button" type="submit">Calculate EMI</button>
                </form>

                <form id="gst-form" class="business-form" data-operation="gst" hidden>
                    <h3>GST Calculator</h3>
                    <p>Calculate GST and the final amount.</p>
                    <label>Amount before GST (₹)
                        <input name="amount" type="number" min="0" step="0.01" placeholder="Example: 1000" required>
                    </label>
                    <label>GST rate
                        <select name="rate">
                            <option value="5">5%</option>
                            <option value="12">12%</option>
                            <option value="18" selected>18%</option>
                            <option value="28">28%</option>
                        </select>
                    </label>
                    <button class="calculate-button" type="submit">Calculate GST</button>
                </form>

                <form id="discount-form" class="business-form" data-operation="discount" hidden>
                    <h3>Discount Calculator</h3>
                    <p>Find out how much you save.</p>
                    <label>Original price (₹)
                        <input name="amount" type="number" min="0" step="0.01" placeholder="Example: 2000" required>
                    </label>
                    <label>Discount (%)
                        <input name="rate" type="number" min="0" max="100" step="0.01" placeholder="Example: 20" required>
                    </label>
                    <button class="calculate-button" type="submit">Calculate Discount</button>
                </form>

                <div id="business-result" class="business-result" aria-live="polite">
                    Enter your values to see the result.
                </div>
            </div>
        </div>

        <aside class="side-column">
            <section class="panel history-panel">
                <div class="side-heading">
                    <h2>Calculation history</h2>
                    <button id="clear-history" class="text-button" type="button">Clear</button>
                </div>
                <div id="history-list" class="history-list">
                    <p id="history-empty">Your calculations will appear here.</p>
                </div>
            </section>

            <section class="system-card">
                <strong>About CalcSpace</strong>
                <p>A simple calculator application powered by PHP.</p>
            </section>
        </aside>
    </section>

    <footer>
        <span>© <?= date('Y') ?> CalcSpace</span>
        <span>Simple. Useful. Reliable.</span>
    </footer>
</main>
</body>
</html>
