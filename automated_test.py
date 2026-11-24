import pytest
import time
import csv
import os
from datetime import datetime
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.chrome.options import Options
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC


# Read test cases from CSV
with open("test_cases.csv", "r", newline="") as file:
    test_cases = list(csv.DictReader(file))


class TestAIGatewayCalculation:

    @pytest.mark.parametrize(
        "test_case",
        test_cases,
        ids=[row["test_case"] for row in test_cases]
    )
    def test_ai_gateway_calculation(self, driver, test_case, request):

        test_id = test_case["test_case"]

        print(f"\n*** Running {test_id} ***")

        try:
            # Navigate to the AI Gateway Dashboard
            url = os.getenv("APP_URL", "http://localhost/menu.php")
            driver.get(url)

            # Enter usage for all 8 models
            for i in range(1, 9):

                usage_field = driver.find_element(
                    By.NAME, "usage" + str(i)
                )

                usage_field.clear()
                usage_field.send_keys(test_case["usage" + str(i)])

            # Select Batch API checkbox if required
            batch_checkbox = driver.find_element(
                By.NAME, "batch_api"
            )

            if test_case["batch_api"].lower() == "yes":
                if not batch_checkbox.is_selected():
                    batch_checkbox.click()

            # Click Calculate Usage button
            driver.find_element(
                By.NAME, "submit_button"
            ).click()

            # Get calculated subtotal
            actual_subtotal = WebDriverWait(
                driver, 10
            ).until(
                EC.visibility_of_element_located(
                    (By.ID, "subtotal_amount")
                )
            ).text.replace("RM", "").strip()

            # Get calculated SST
            actual_sst = driver.find_element(
                By.ID, "sst_amount"
            ).text.replace("RM", "").strip()

            # Get final amount
            actual_total = driver.find_element(
                By.ID, "total_amount"
            ).text.replace("RM", "").strip()

            # Expected values
            expected_subtotal = float(test_case["expected_subtotal"])
            expected_sst = float(test_case["expected_sst"])
            expected_total = float(test_case["expected_total"])

            # Verify subtotal
            assert float(actual_subtotal) == pytest.approx(
                expected_subtotal, abs=0.01
            ), "Incorrect subtotal"

            # Verify SST
            assert float(actual_sst) == pytest.approx(
                expected_sst, abs=0.01
            ), "Incorrect SST"

            # Verify total amount
            assert float(actual_total) == pytest.approx(
                expected_total, abs=0.01
            ), "Incorrect total amount"

            # Count displayed models
            model_rows = driver.find_elements(
                By.CSS_SELECTOR, "table tbody tr"
            )

            actual_models = 0

            for row in model_rows:
                if row.get_attribute("innerText").strip() != "No usage entered.":
                    actual_models += 1

            expected_models = int(test_case["expected_models"])

            assert actual_models == expected_models, (
                "Incorrect number of models displayed"
            )

            print(f"{test_id}: PASS")

        finally:
            # Take screenshot after test execution
            os.makedirs("screenshots", exist_ok=True)

            timestamp = datetime.now().strftime("%Y%m%d_%H%M%S")

            screenshot_path = os.path.join(
                "screenshots",
                f"{test_id}_{timestamp}.png"
            )

            driver.save_screenshot(screenshot_path)

            # Store screenshot path for conftest.py
            request.node._screenshot_path = screenshot_path

            print("Screenshot saved:", screenshot_path)
