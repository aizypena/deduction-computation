<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Deduction Calculator UI</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-1: #f1f8e9;
            --bg-2: #d7f4e3;
            --card: #fefef4;
            --ink: #1f2a1f;
            --muted: #56725f;
            --line: #9bc7ad;
            --accent: #0b7a58;
            --accent-soft: #d2f2e6;
            --warn: #ef8e22;
            --danger: #d84238;
            --radius: 20px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Space Grotesk", sans-serif;
            color: var(--ink);
            background: #eef4ee;
            display: grid;
            place-items: center;
            padding: 28px;
        }

        .calculator {
            width: min(1100px, 100%);
            position: relative;
            z-index: 1;
            background: color-mix(in srgb, var(--card) 86%, white);
            border: 1px solid color-mix(in srgb, var(--line) 48%, white);
            border-radius: calc(var(--radius) + 8px);
            box-shadow: 0 24px 80px rgba(13, 47, 32, 0.14);
            overflow: hidden;
            animation: rise 0.8s cubic-bezier(.2, .7, .2, 1);
        }

        .header {
            padding: 28px 30px 22px;
            border-bottom: 1px solid color-mix(in srgb, var(--line) 44%, white);
            background: linear-gradient(120deg, rgba(255, 255, 255, 0.9), rgba(224, 245, 232, 0.85));
        }

        .kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.78rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 8px 12px;
            border-radius: 999px;
            background: var(--accent-soft);
            border: 1px solid var(--line);
            color: var(--accent);
            margin-bottom: 12px;
        }

        h1 {
            margin: 0;
            font-family: "Sora", sans-serif;
            font-size: clamp(1.6rem, 2.7vw, 2.3rem);
            letter-spacing: -0.03em;
        }

        .subtitle {
            margin-top: 10px;
            color: var(--muted);
            font-size: 0.98rem;
            max-width: 68ch;
        }

        .content {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 0;
        }

        .panel {
            padding: 24px 30px 30px;
        }

        .panel.left {
            border-right: 1px dashed color-mix(in srgb, var(--line) 55%, white);
        }

        .section-title {
            margin: 0 0 14px;
            font-family: "Sora", sans-serif;
            font-size: 1.02rem;
        }

        .grid {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 7px;
            opacity: 0;
            animation: rise 0.55s ease forwards;
        }

        .field:nth-child(1) { animation-delay: 0.06s; }
        .field:nth-child(2) { animation-delay: 0.12s; }
        .field:nth-child(3) { animation-delay: 0.18s; }
        .field:nth-child(4) { animation-delay: 0.24s; }
        .field:nth-child(5) { animation-delay: 0.3s; }
        .field:nth-child(6) { animation-delay: 0.36s; }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 0.82rem;
            color: var(--muted);
            font-weight: 600;
        }

        input,
        select {
            width: 100%;
            border: 1px solid color-mix(in srgb, var(--line) 60%, #ffffff);
            border-radius: 12px;
            background: #fbfffb;
            padding: 12px 13px;
            font-size: 0.95rem;
            font-family: inherit;
            color: var(--ink);
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input:focus,
        select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(11, 122, 88, 0.16);
        }

        .actions {
            margin-top: 16px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            border: none;
            border-radius: 12px;
            padding: 11px 16px;
            font-family: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .btn.primary {
            background: var(--accent);
            color: white;
        }

        .btn.secondary {
            background: #eefbf4;
            color: var(--accent);
            border: 1px solid var(--line);
        }

        .deduction-list {
            display: grid;
            gap: 12px;
            margin-top: 4px;
        }

        .deduction-item {
            border: 1px solid color-mix(in srgb, var(--line) 58%, white);
            border-radius: 14px;
            padding: 14px;
            background: linear-gradient(145deg, #fcfffa, #f2fcf5);
            display: grid;
            grid-template-columns: auto 1fr auto;
            gap: 12px;
            align-items: center;
            opacity: 0;
            animation: rise 0.65s ease forwards;
        }

        .deduction-item:nth-child(1) { animation-delay: 0.22s; }
        .deduction-item:nth-child(2) { animation-delay: 0.3s; }
        .deduction-item:nth-child(3) { animation-delay: 0.38s; }

        .chip {
            min-width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-weight: 700;
            color: white;
        }

        .chip.pagibig { background: #1f9d69; }
        .chip.sss { background: #f0a22d; }
        .chip.philhealth { background: #d95a45; }
        .deduction-name {
            margin: 0;
            font-weight: 700;
            font-size: 0.96rem;
        }

        .deduction-note {
            margin: 3px 0 0;
            font-size: 0.8rem;
            color: var(--muted);
        }

        .amount {
            font-family: "Sora", sans-serif;
            font-size: 1rem;
            font-weight: 700;
            color: var(--ink);
        }

        .summary {
            margin-top: 14px;
            border: 1px solid #9fd2b4;
            border-radius: 16px;
            padding: 14px 16px;
            background: linear-gradient(120deg, #e9f9ef, #f8ffec);
        }

        .contribution-table-wrap {
            margin-top: 14px;
            border: 1px solid color-mix(in srgb, var(--line) 58%, white);
            border-radius: 14px;
            overflow: hidden;
            background: #fbfffb;
        }

        .contribution-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.86rem;
        }

        .contribution-table th,
        .contribution-table td {
            padding: 10px 12px;
            border-bottom: 1px solid color-mix(in srgb, var(--line) 40%, white);
            text-align: right;
        }

        .contribution-table th:first-child,
        .contribution-table td:first-child {
            text-align: left;
        }

        .contribution-table thead th {
            background: #eefbf4;
            color: var(--ink);
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .contribution-table tfoot td {
            background: #f3fff7;
            font-weight: 700;
        }

        .contribution-table tr:last-child td {
            border-bottom: none;
        }

        .summary-label {
            margin: 0;
            color: var(--muted);
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .summary-value {
            margin: 6px 0 0;
            font-family: "Sora", sans-serif;
            font-size: 1.7rem;
            letter-spacing: -0.02em;
        }

        .footer-note {
            margin-top: 14px;
            font-size: 0.8rem;
            color: var(--muted);
            line-height: 1.45;
        }

        .calc-note {
            margin-top: 10px;
            font-size: 0.8rem;
            color: var(--muted);
            line-height: 1.4;
        }

        @media (max-width: 900px) {
            .content {
                grid-template-columns: 1fr;
            }

            .panel.left {
                border-right: 0;
                border-bottom: 1px dashed color-mix(in srgb, var(--line) 55%, white);
            }
        }

        @media (max-width: 620px) {
            body {
                padding: 14px;
            }

            .header,
            .panel {
                padding-left: 16px;
                padding-right: 16px;
            }

            .grid {
                grid-template-columns: 1fr;
            }
        }

        @keyframes rise {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

    </style>
</head>
<body>
    <main class="calculator" aria-label="Deduction calculator UI">
        <header class="header">
            <span class="kicker">Payroll Preview Interface</span>
            <h1>Deduction Calculator</h1>
            <p class="subtitle">
                Compute employee deductions for Pag-IBIG, SSS, and PhilHealth using gross monthly compensation.
            </p>
        </header>

        <div class="content">
            <section class="panel left">
                <h2 class="section-title">Employee Inputs</h2>
                <form id="deduction-form">
                    <div class="grid">
                        <div class="field full">
                            <label for="monthly-rate">Monthly Gross Salary</label>
                            <input id="monthly-rate" type="text" inputmode="decimal" placeholder="PHP 25,000.00">
                        </div>

                        <div class="field">
                            <label for="pagibig-employee-rate">Pag-IBIG Employee Rate (%)</label>
                            <input id="pagibig-employee-rate" type="number" step="0.01" min="0" placeholder="Default: 2">
                        </div>

                        <div class="field">
                            <label for="pagibig-employer-rate">Pag-IBIG Employer Rate (%)</label>
                            <input id="pagibig-employer-rate" type="number" step="0.01" min="0" placeholder="Default: 2">
                        </div>

                        <div class="field">
                            <label for="sss-employee-rate">SSS Employee Rate (%)</label>
                            <input id="sss-employee-rate" type="number" step="0.01" min="0" placeholder="Default: 5">
                        </div>

                        <div class="field">
                            <label for="sss-employer-rate">SSS Employer Rate (%)</label>
                            <input id="sss-employer-rate" type="number" step="0.01" min="0" placeholder="Default: 10">
                        </div>

                        <div class="field">
                            <label for="philhealth-employee-rate">PhilHealth Employee Rate (%)</label>
                            <input id="philhealth-employee-rate" type="number" step="0.01" min="0" placeholder="Default: 2.5">
                        </div>

                        <div class="field">
                            <label for="philhealth-employer-rate">PhilHealth Employer Rate (%)</label>
                            <input id="philhealth-employer-rate" type="number" step="0.01" min="0" placeholder="Default: 2.5">
                        </div>
                    </div>

                    <p class="calc-note">Leave rate fields blank to use the default percentages already configured in the calculator.</p>

                    <div class="actions">
                        <button id="calculate-btn" type="button" class="btn primary">Calculate Deductions</button>
                        <button id="reset-btn" type="button" class="btn secondary">Reset Fields</button>
                    </div>
                </form>
            </section>

            <section class="panel">
                <h2 class="section-title">Contribution Breakdown</h2>

                <div class="deduction-list">
                    <article class="deduction-item">
                        <div class="chip pagibig">P</div>
                        <div>
                            <p class="deduction-name">Pag-IBIG</p>
                            <p class="deduction-note">Employee 2% + Employer 2% of gross salary (no cap)</p>
                        </div>
                        <p id="pagibig-amount" class="amount">PHP 0.00</p>
                    </article>

                    <article class="deduction-item">
                        <div class="chip sss">S</div>
                        <div>
                            <p class="deduction-name">SSS</p>
                            <p class="deduction-note">Total contribution (employee + employer), including EC and WISP when applicable</p>
                        </div>
                        <p id="sss-amount" class="amount">PHP 0.00</p>
                    </article>

                    <article class="deduction-item">
                        <div class="chip philhealth">PH</div>
                        <div>
                            <p class="deduction-name">PhilHealth</p>
                            <p class="deduction-note">Total contribution at 5% premium (min PHP 500, max PHP 5,000)</p>
                        </div>
                        <p id="philhealth-amount" class="amount">PHP 0.00</p>
                    </article>

                </div>

                <p id="sss-detail-note" class="calc-note">
                    SSS Details: MSC PHP 0.00, EC PHP 0.00 (employer-paid), WISP PHP 0.00
                </p>

                <p id="rates-detail-note" class="calc-note">
                    Rates in use: Defaults will apply when percentage fields are empty.
                </p>

                <p id="tax-detail-note" class="calc-note">
                    Tax Details: Annual taxable income is based on (Gross minus total contribution deduction) x 12.
                </p>

                <div class="contribution-table-wrap" aria-label="Contribution table for employee and employer share">
                    <table class="contribution-table">
                        <thead>
                            <tr>
                                <th>Contribution</th>
                                <th>Employee</th>
                                <th>Employer</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Pag-IBIG</td>
                                <td id="table-pagibig-employee">PHP 0.00</td>
                                <td id="table-pagibig-employer">PHP 0.00</td>
                            </tr>
                            <tr>
                                <td>SSS</td>
                                <td id="table-sss-employee">PHP 0.00</td>
                                <td id="table-sss-employer">PHP 0.00</td>
                            </tr>
                            <tr>
                                <td>PhilHealth</td>
                                <td id="table-philhealth-employee">PHP 0.00</td>
                                <td id="table-philhealth-employer">PHP 0.00</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td>Total</td>
                                <td id="table-total-employee">PHP 0.00</td>
                                <td id="table-total-employer">PHP 0.00</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="summary">
                    <p class="summary-label">Total Contribution Deduction</p>
                    <p id="total-deductions" class="amount">PHP 0.00</p>
                    <p class="summary-label">Estimated Net Pay</p>
                    <p id="net-pay" class="summary-value">PHP 0.00</p>
                </div>

                <div class="summary">
                    <p class="summary-label">Taxable Annual Income</p>
                    <p id="annual-taxable-income" class="amount">PHP 0.00</p>
                    <p class="summary-label">Estimated Annual Income Tax</p>
                    <p id="annual-income-tax" class="summary-value">PHP 0.00</p>
                </div>

                <p class="footer-note">
                    Note: Income tax is shown separately as an annual estimate and is not included in contribution deductions.
                </p>
            </section>
        </div>
    </main>

    <script type="module" src="{{ asset('js/deduction-calculator.js') }}"></script>
</body>
</html>
