<?php
if (!isset($_POST['submit_button'])) {
    echo "No order submitted. Please return and enter your usage.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LLM AI Gateway Usage Summary</title>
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
        .summary-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 24px;
            flex-wrap: wrap;
            gap: 20px;
        }
        .notes p { margin: 6px 0; color: #475569; font-size: 15px; }
        .totals { text-align: right; }
        .totals p { margin: 6px 0; font-size: 16px; color: #475569; }
        .totals h3 { margin: 12px 0 0; font-size: 22px; color: #4f46e5; }
        button {
            margin-top: 16px;
            background: #e2e8f0;
            color: #1e293b;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }
        button:hover { background: #cbd5e1; }
    </style>
</head>
<body>

<div class="container">
    <h2>LLM AI Gateway Usage Summary</h2>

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

        $total = 0;
        $batch_discount = isset($_POST['batch_api']);
        $discount_rate = $batch_discount ? 0.50 : 0;
    ?>

    <table>
        <thead>
            <tr>
                <th>Provider</th>
                <th>Model Name</th>
                <th>Price (RM)</th>
                <th>Usage (M Tokens)</th>
                <th>Subtotal (RM)</th>
            </tr>
        </thead>
        <tbody>
            <?php
                for ($i = 0; $i < 8; $i++) {
                    $usage = isset($_POST['usage' . ($i + 1)]) ? max(0, (float)$_POST['usage' . ($i + 1)]) : 0;
                    $subtotal = ($models[$i][2] * $usage) * (1 - $discount_rate);
                    $total += $subtotal;

                    if ($usage > 0):
            ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($models[$i][0]); ?></strong></td>
                <td><?php echo htmlspecialchars($models[$i][1]); ?></td>
                <td><?php echo number_format($models[$i][2], 2); ?></td>
                <td><?php echo number_format($usage, 2); ?></td>
                <td><?php echo number_format($subtotal, 2); ?></td>
            </tr>
            <?php
                    endif;
                }

                if ($total == 0) {
                    echo "<tr><td colspan='5' style='text-align:center; color:#64748b;'>No usage entered.</td></tr>";
                }

                $sst = $total * 0.06;
                $grand_total = $total + $sst;
            ?>
        </tbody>
    </table>

    <div class="summary-section">
        <div class="notes">
            <p><strong>Batch API Discount:</strong> <?php echo $batch_discount ? "50% Discount Applied" : "No Discount"; ?></p>
            <p><strong>SST Rate:</strong> 6%</p>
            <button onclick="window.location.href='menu.php'">← Back to Dashboard</button>
        </div>

        <div class="totals">
            <p>Subtotal: <strong id="subtotal_amount">RM <?php echo number_format($total, 2); ?></strong></p>
            <p>SST (6%): <strong id="sst_amount">RM <?php echo number_format($sst, 2); ?></strong></p>
            <h3>Total: <span id="total_amount">RM <?php echo number_format($grand_total, 2); ?></span></h3>
        </div>
    </div>
</div>

</body>
</html>
