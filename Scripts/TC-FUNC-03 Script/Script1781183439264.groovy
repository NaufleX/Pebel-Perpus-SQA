import com.kms.katalon.core.webui.keyword.WebUiBuiltInKeywords as WebUI
import com.kms.katalon.core.util.KeywordUtil as KeywordUtil
import com.kms.katalon.core.testobject.TestObject
import com.kms.katalon.core.testobject.ConditionType

// HELPER FUNCTION: Creates a Test Object on-the-fly using standard XPaths
TestObject dynamicObject(String xpathValue) {
    TestObject to = new TestObject()
    to.addProperty("xpath", ConditionType.EQUALS, xpathValue)
    return to
}

// 1. CONFIGURATION
String baseUrl = "http://localhost:8000" 

// 2. INITIALIZE AUTOMATION ENGINE
WebUI.openBrowser('')
WebUI.maximizeWindow()
WebUI.navigateToUrl(baseUrl + '/index.php?page=login')
WebUI.waitForPageLoad(5)

// 3. SYNCHRONOUS BROWSER FETCH (Successfully returns TEST12)
String captcha = ""
try {
    String jsScript = """
        var xhr = new XMLHttpRequest();
        xhr.open('GET', '${baseUrl}/temp/get_captcha_for_test.php', false);
        xhr.send(null);
        
        if (xhr.status === 200) {
            try {
                var data = JSON.parse(xhr.responseText);
                return data.captcha || 'ERROR_EMPTY';
            } catch(e) {
                return 'ERROR_JSON';
            }
        } else {
            return 'ERROR_HTTP_' + xhr.status;
        }
    """
    captcha = WebUI.executeJavaScript(jsScript, null)
    println('--> ACTIVE CAPTCHA TOKEN: ' + captcha)
} catch (Exception e) {
    println('✗ JavaScript execution interface error: ' + e.message)
}

// 4. VALIDATION SANITY CHECK
if (captcha == null || captcha.trim().isEmpty() || captcha.contains("ERROR")) {
    WebUI.closeBrowser()
    KeywordUtil.markFailedAndStop("❌ TEST ABORTED: Failed to acquire valid CAPTCHA. Server returned: " + captcha)
}

// 5. INTRODUCE CORE AUTHENTICATION FLOW (Using Dynamic Independent Locators)
// Automatically targets elements by name, id, or input type properties
TestObject emailField    = dynamicObject("//input[@name='email' or @type='email' or @id='email']")
TestObject passwordField = dynamicObject("//input[@name='password' or @type='password' or @id='password']")
TestObject captchaField  = dynamicObject("//input[@name='captcha' or @id='captcha']")
TestObject loginButton   = dynamicObject("//button[@type='submit'] | //input[@type='submit'] | //button[contains(text(), 'Login')]")

WebUI.setText(emailField, 'superadmin@staff.pnj.ac.id')
WebUI.setText(passwordField, 'password123')
WebUI.setText(captchaField, captcha)
WebUI.click(loginButton)
WebUI.waitForPageLoad(5)

// 6. ROUTE INTEGRATION INTERACTION
WebUI.navigateToUrl(baseUrl + '/index.php?page=admin&action=laporan')
WebUI.waitForPageLoad(3)

// Dynamic Locators for Tab Elements based on layout text
TestObject bulananTab  = dynamicObject("//*[contains(text(), 'Bulan')]")
TestObject tahunanTab  = dynamicObject("/*[contains(text(), 'Tahunan')]")

try {
    WebUI.click(bulananTab)
    println('✓ Successfully switched to Bulanan tab')
    
    WebUI.click(tahunanTab)
    println('✓ Successfully switched to Tahunan tab')
    
    println('✓ PASS: Tab switching integration works perfectly!')
} catch (Exception e) {
    KeywordUtil.markFailed('❌ TEST FAILED: Tab interface elements were missing or unreachable: ' + e.message)
} finally {
    WebUI.closeBrowser()
}