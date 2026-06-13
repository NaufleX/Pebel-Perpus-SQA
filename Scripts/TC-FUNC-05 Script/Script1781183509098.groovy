import static com.kms.katalon.core.testobject.ObjectRepository.findTestObject
import com.kms.katalon.core.webui.keyword.WebUiBuiltInKeywords as WebUI
import com.kms.katalon.core.util.KeywordUtil as KeywordUtil
import com.kms.katalon.core.testobject.TestObject
import com.kms.katalon.core.testobject.ConditionType

// HELPER FUNCTION: Generates highly stable dynamic test objects
TestObject dynamicObject(String xpathValue) {
    TestObject to = new TestObject()
    to.addProperty("xpath", ConditionType.EQUALS, xpathValue)
    return to
}

// 1. CONFIGURATION
String baseUrl = "http://localhost:8000"

// 2. INITIALIZE ENGINE
WebUI.openBrowser('')
WebUI.maximizeWindow()
WebUI.navigateToUrl(baseUrl + '/index.php?page=login')
WebUI.waitForPageLoad(5)
WebUI.delay(2) 

// 3. BROWSER-LEVEL CAPTCHA EXTRACTION
String captcha = ""
try {
    String jsScript = """
        var xhr = new XMLHttpRequest();
        xhr.open('GET', '${baseUrl}/temp/get_captcha_for_test.php', false);
        xhr.send(null);
        if (xhr.status === 200) {
            try {
                var data = JSON.parse(xhr.responseText);
                return data.captcha || 'ERROR_EMPTY_SESSION';
            } catch(e) { return 'ERROR_INVALID_JSON'; }
        } else { return 'ERROR_HTTP_STATUS_' + xhr.status; }
    """
    captcha = WebUI.executeJavaScript(jsScript, null)
    println('--> BROWSER RETRIEVED CAPTCHA: ' + captcha)
} catch (Exception e) {
    println('✗ Browser execution bridge error: ' + e.message)
}

if (captcha == null || captcha.trim().isEmpty() || captcha.contains("ERROR")) {
    WebUI.closeBrowser()
    KeywordUtil.markFailedAndStop("❌ TEST ABORTED: CAPTCHA injection gateway failed.")
}

// 4. EXECUTE AUTHENTICATION FLOW (Superadmin)
TestObject emailField    = dynamicObject("//input[@name='email' or @type='email' or @id='email']")
TestObject passwordField = dynamicObject("//input[@name='password' or @type='password' or @id='password']")
TestObject captchaField  = dynamicObject("//input[@name='captcha' or @id='captcha']")
TestObject loginButton   = dynamicObject("//button[@type='submit'] | //input[@type='submit'] | //button[contains(text(), 'Login')]")

WebUI.setText(emailField, 'superadmin@staff.pnj.ac.id')
WebUI.setText(passwordField, 'password123')
WebUI.setText(captchaField, captcha)
WebUI.click(loginButton)
WebUI.waitForPageLoad(5)

// 5. NAVIGATE TO REPORTS PAGE
WebUI.navigateToUrl(baseUrl + '/index.php?page=admin&action=laporan')
WebUI.waitForPageLoad(5)

try {
    // A. Click the 'Bulanan' Tab
    TestObject bulananTabButton = dynamicObject("//button[@id='btn-bulanan' or contains(text(), 'Bulanan')]")
    WebUI.click(bulananTabButton)
    println('✓ Navigation: Clicked Monthly Report Tab')

    // B. Robust dynamic XPaths tracking localized Indonesian dropdown attributes inside the active tab container
    TestObject monthDropdown = dynamicObject("//select[contains(@name, 'bulan') or contains(@id, 'bulan') or contains(@name, 'month')]")
    TestObject yearDropdown  = dynamicObject("//select[contains(@name, 'tahun') or contains(@id, 'tahun') or contains(@name, 'year')]")

    // C. Wait for dropdown elements to load and clear UI transitions
    WebUI.waitForElementVisible(monthDropdown, 5)
    WebUI.waitForElementClickable(monthDropdown, 5)
    
    // D. Select Options by Value (March = "3", Year = "2026")
    WebUI.selectOptionByValue(monthDropdown, "3", false)
    WebUI.selectOptionByValue(yearDropdown, "2026", false)
    
    WebUI.delay(2) // Brief pause to visually observe the applied March 2026 dataset
    println('✓ Functional Check: Successfully selected March 2026 from dropdown menus.')
    KeywordUtil.markPassed('✓ PASS: Dropdown verification flow successful.')

} catch (Exception e) {
    KeywordUtil.markFailed('❌ TEST FAILED: Dropdown interaction failed: ' + e.message)
} finally {
    WebUI.closeBrowser()
}