import pytest
import pytest_html
import os
import base64

from selenium import webdriver
from selenium.webdriver.chrome.options import Options


@pytest.fixture
def driver():

    options = Options()

    # Headless mode for GitHub Actions
    if os.getenv("GITHUB_ACTIONS") == "true":
        options.add_argument("--headless=new")

    # Chrome settings
    options.add_argument("--no-sandbox")
    options.add_argument("--disable-dev-shm-usage")
    options.add_argument("--disable-extensions")
    options.add_argument("--disable-popup-blocking")
    options.add_argument("--disable-notifications")
    options.add_argument("--no-first-run")

    # Use Chrome path if provided
    chrome_path = os.getenv("CHROME_PATH")

    if chrome_path:
        options.binary_location = chrome_path

    # Start Chrome
    browser = webdriver.Chrome(options=options)

    browser.set_window_size(1000, 900)

    yield browser

    # Close browser after each test
    browser.quit()


# Attach screenshots to HTML report
@pytest.hookimpl(hookwrapper=True)
def pytest_runtest_makereport(item, call):

    outcome = yield
    report = outcome.get_result()

    if report.when != "call":
        return

    screenshot_path = getattr(
        item, "_screenshot_path", None
    )

    if screenshot_path and os.path.exists(screenshot_path):

        with open(screenshot_path, "rb") as image_file:
            image_data = base64.b64encode(
                image_file.read()
            ).decode("utf-8")

        report.extras = getattr(report, "extras", [])

        report.extras.append(
            pytest_html.extras.image(
                image_data,
                mime_type="image/png"
            )
        )
