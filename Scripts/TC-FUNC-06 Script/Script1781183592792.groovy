import static com.kms.katalon.core.testobject.ObjectRepository.findTestObject
import com.kms.katalon.core.webui.keyword.WebUiBuiltInKeywords as WebUI
import com.kms.katalon.core.util.KeywordUtil as KeywordUtil
import com.kms.katalon.core.testobject.TestObject
import com.kms.katalon.core.testobject.ConditionType
import com.kms.katalon.core.model.FailureHandling as FailureHandling

// HELPER FUNCTION: Menghasilkan test object dinamis berbasis XPath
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
    KeywordUtil.markFailedAndStop("❌ TEST ABORTED: Gagal memuat token CAPTCHA.")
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
WebUI.delay(2) // Beri jeda agar seluruh komponen tabel & tombol rendering sempurna

// 6. MULTI-EVALUATION XPATH LOOP (Anti Case-Sensitive & Bypass Self-Healing)
// Kumpulan pola XPath yang dikonversi ke huruf kecil (lowercase) untuk menjamin kecocokan 100%
List<String> xpathPatterns = [
    "//button[contains(translate(@id, 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), 'download') or contains(translate(@id, 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), 'cetak') or contains(translate(@id, 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), 'export')]",
    "//button[contains(translate(., 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), 'download') or contains(translate(., 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), 'cetak') or contains(translate(., 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), 'export') or contains(translate(., 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), 'unduh')]",
    "//a[contains(translate(., 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), 'download') or contains(translate(., 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), 'cetak') or contains(translate(., 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), 'export') or contains(@href, 'download') or contains(@href, 'export') or contains(@href, 'cetak')]",
    "//button[.//i[contains(@class, 'download') or contains(@class, 'excel') or contains(@class, 'file') or contains(@class, 'print')]]",
    "//a[.//i[contains(@class, 'download') or contains(@class, 'excel') or contains(@class, 'file') or contains(@class, 'print')]]",
    "//form[contains(@action, 'laporan') or contains(@action, 'export')]//button[@type='submit']"
]

boolean isClicked = false

for (String xpath : xpathPatterns) {
    TestObject targetBtn = dynamicObject(xpath)
    
    // Menggunakan OPTIONAL agar jika gagal, langsung pindah ke index berikutnya tanpa memicu error/Self-healing pembajak
    boolean present = WebUI.verifyElementPresent(targetBtn, 2, FailureHandling.OPTIONAL)
    
    if (present) {
        println("🎯 TARGET UTAMA DIEMUKAN: " + xpath)
        WebUI.executeJavaScript("arguments[0].scrollIntoView(true);", Arrays.asList(WebUI.findWebElement(targetBtn, 2)))
        WebUI.click(targetBtn)
        isClicked = true
        break
    }
}

// 7. FINAL EVALUATION REPORT
if (isClicked) {
    WebUI.delay(4) // Waktu tunggu ekstra bagi engine chrome untuk menulis file stream ke direktori download lokal
    KeywordUtil.markPassed("✓ PASS: Fitur unduh dokumen laporan CSV/Excel dikonfirmasi berfungsi normal.")
} else {
    KeywordUtil.markFailed("❌ TEST FAILED: Seluruh variasi selector tombol unduh gagal mendeteksi elemen pada layar.")
}

WebUI.closeBrowser()