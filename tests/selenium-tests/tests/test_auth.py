import pytest
from pages.login_page import LoginPage

class TestAuth:
    """
    Suite de tests pour l'authentification.
    """

    def test_login_failure(self, driver, base_url):
        """
        Test qu'une connexion avec des identifiants invalides échoue.
        """
        login_page = LoginPage(driver, base_url)
        
        # 1. Aller sur la page de login
        login_page.navigate()
        
        # 2. Tenter de se connecter avec de faux identifiants
        login_page.login("fake@example.com", "wrongpassword")
        
        # 3. Vérifier qu'un message d'erreur est présent
        # Note: Laravel affiche souvent "These credentials do not match our records."
        body_text = login_page.get_error_message()
        assert "These credentials do not match our records" in body_text or "identifiants ne correspondent pas" in body_text

    # Note: Pour tester le succès, il faudrait un utilisateur réel en base de données.
    # def test_login_success(self, driver, base_url):
    #     ...
