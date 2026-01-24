from selenium.webdriver.common.by import By
from .base_page import BasePage

class LoginPage(BasePage):
    """
    Page Object pour la page de connexion (/login).
    """
    # Locators
    EMAIL_INPUT = (By.NAME, "email")
    PASSWORD_INPUT = (By.NAME, "password")
    LOGIN_BUTTON = (By.TAG_NAME, "button") # ou un ID spécifique si disponible
    ERROR_MESSAGE = (By.CLASS_NAME, "text-red-600") # Adapter selon votre CSS (Tailwind souvent text-red-600 ou list-disc pour les erreurs)

    def __init__(self, driver, base_url):
        super().__init__(driver)
        self.url = f"{base_url}/login"

    def navigate(self):
        self.open(self.url)

    def login(self, email, password):
        self.enter_text(self.EMAIL_INPUT, email)
        self.enter_text(self.PASSWORD_INPUT, password)
        self.click(self.LOGIN_BUTTON)

    def get_error_message(self):
        # Cette méthode dépend fortement de comment Laravel affiche les erreurs (souvent dans une liste ul/li ou div)
        # Ici on suppose qu'il y a un élément contenant le texte d'erreur
        return self.driver.find_element(By.TAG_NAME, "body").text
