import pytest
from selenium import webdriver
from selenium.webdriver.chrome.service import Service as ChromeService
from webdriver_manager.chrome import ChromeDriverManager
import os
from datetime import datetime

@pytest.fixture(scope="session")
def driver():
    """
    Fixture pour initialiser le WebDriver une seule fois par session de test.
    """
    # Configuration Chrome (Headless ou non)
    options = webdriver.ChromeOptions()
    # options.add_argument("--headless") # Décommenter pour ne pas voir le navigateur
    options.add_argument("--no-sandbox")
    options.add_argument("--disable-dev-shm-usage")
    
    driver = webdriver.Chrome(service=ChromeService(ChromeDriverManager().install()), options=options)
    driver.maximize_window()
    
    yield driver
    
    driver.quit()

@pytest.fixture(scope="session")
def base_url():
    return "http://127.0.0.1:8000"

@pytest.hookimpl(tryfirst=True, hookwrapper=True)
def pytest_runtest_makereport(item, call):
    """
    Hook pour prendre une capture d'écran en cas d'échec.
    """
    outcome = yield
    rep = outcome.get_result()
    
    if rep.when == "call" and rep.failed:
        mode = "a" if os.path.exists("failures") else "w"
        try:
            driver = item.funcargs['driver']
            now = datetime.now().strftime('%Y-%m-%d_%H-%M-%S')
            screenshot_path = f"tests/selenium-tests/screenshots/{item.name}_{now}.png"
            driver.save_screenshot(screenshot_path)
            print(f"Screenshot saved to {screenshot_path}")
        except Exception as e:
            print(f"Failed to take screenshot: {e}")
