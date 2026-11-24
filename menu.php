<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LLM AI Gateway Dashboard</title>
    <style>
        body {
            background: #f8fafc;
            color: #1e293b;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            margin: 40px 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #ffffff;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        h2 { margin-top: 0; color: #0f172a; font-weight: 600; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        th {
            background: #f1f5f9;
            color: #475569;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        tr:hover { background: #f8fafc; }
        input[type="number"] {
            width: 110px;
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }
        input[type="number"]:focus {
            outline: none;
            border-color: #4f46e5;
        }
        .footer-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 24px;
            flex-wrap: wrap;
            gap: 15px;
        }
        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-weight: 500;
        }
        button {
            background: #4f46e5;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }
        button:hover { background: #4338ca; }
    </style>
</head>
<body>

<div class="container">
    <h2>LLM AI Gateway Dashboard</h2>

    <?php
        $models = array(
            array("OpenAI", "GPT-4o", 10.00),
            array("OpenAI", "GPT-4o Mini", 4.50),
            array("Anthropic", "Claude 3.5 Sonnet", 15.00),
            array("Anthropic", "Claude 3.5 Haiku", 5.00),
            array("Google", "Gemini 2.0 Flash", 3.00),
            array("Google", "Gemini 2.0 Pro", 10.00),
            array("Meta", "Llama 3.3 70B", 4.00),
            array("DeepSeek", "DeepSeek V3", 3.00)
        );
    ?>

    <form action="cart.php" method="post">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Provider</th>
                    <th>Model Name</th>
                    <th>Price (RM / 1M Tokens)</th>
                    <th>Usage (Million Tokens)</th>
                </tr>
            </thead>
            <tbody>
                <?php for ($i = 0; $i < 8; $i++): ?>
                <tr>
                    <td><?php echo $i + 1; ?></td>
                    <td><strong><?php echo $models[$i][0]; ?></strong></td>
                    <td><?php echo $models[$i][1]; ?></td>
                    <td>RM <?php echo number_format($models[$i][2], 2); ?></td>
                    <td>
                        <input type="number" name="usage<?php echo $i + 1; ?>" min="0" step="any" value="0">
                    </td>
                </tr>
                <?php endfor; ?>
            </tbody>
        </table>

        <div class="footer-bar">
            <label class="checkbox-label">
                <input type="checkbox" name="batch_api" value="yes">
                Apply Batch API (50% discount) to all models
            </label>

            <button name="submit_button" type="submit">Calculate Usage</button>
        </div>
    </form>
</div>

</body>
</html>
