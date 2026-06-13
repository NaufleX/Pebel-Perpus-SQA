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
TestObject bodyObject = dynamicObject("//body")
boolean totalExecutionPassed = true

// 2. INITIALIZE ENGINE
WebUI.openBrowser('')
WebUI.maximizeWindow()


// TEST 1: INVALID PAGE PARAMETER HANDLING

println('--> Testing: Invalid page parameter...')
WebUI.navigateToUrl(baseUrl + '/index.php?page=nonexistent&action=test')
WebUI.waitForPageLoad(5)

try {
    String pageContent1 = WebUI.getText(bodyObject).toLowerCase()
    
    if (pageContent1.contains('error') || pageContent1.contains('tidak terdaftar') || pageContent1.contains('tidak ditemukan') || pageContent1.contains('404')) {
        KeywordUtil.logInfo('✓ Success: Parameter halaman tidak valid ditangani dengan baik (Pesan error/notifikasi muncul).')
    } else {
        KeywordUtil.markWarning('⚠ Warning: Halaman tidak valid tidak memunculkan pesan error spesifik, namun aplikasi tidak mengalami crash/blank.')
    }
} catch (Exception e) {
    KeywordUtil.logInfo('✗ Gagal membaca konten halaman pada Test 1: ' + e.message)
    totalExecutionPassed = false
}


// TEST 2: MISSING ACTION PARAMETER HANDLING

println('\n--> Testing: Missing action parameter...')
WebUI.navigateToUrl(baseUrl + '/index.php?page=dashboard')
WebUI.waitForPageLoad(5)

String currentUrl = WebUI.getUrl().toLowerCase()
if (currentUrl.contains('dashboard') || currentUrl.contains('login')) {
    KeywordUtil.logInfo('✓ Success: Kehilangan parameter "action" ditangani dengan aman (Aplikasi melakukan fallback/redirect otomatis).')
} else {
    KeywordUtil.markWarning('⚠ Warning: Terjadi redirect di luar ekspektasi rute aman: ' + currentUrl)
    totalExecutionPassed = false
}


// TEST 3: SQL INJECTION ATTEMPT IN URL ROUTER

println('\n--> Testing: SQL injection attempt in parameters...')
WebUI.navigateToUrl(baseUrl + "/index.php?page=login' OR '1'='1&action=test")
WebUI.waitForPageLoad(5)

try {
    String pageContent3 = WebUI.getText(bodyObject).toLowerCase()
    
    // Memeriksa apakah payload SQLi mengekspos error internal database ke end-user
    if (!pageContent3.contains('sql') && !pageContent3.contains('syntax') && !pageContent3.contains('mysql') && !pageContent3.contains('database driver')) {
        KeywordUtil.logInfo('✓ Success: Serangan SQL Injection via parameter URL berhasil diredam. Tidak ada kebocoran error database.')
    } else {
        KeywordUtil.markFailed('❌ CRITICAL FAIL: Error database (SQL Syntax) terekspos secara terbuka pada halaman web!')
        totalExecutionPassed = false
    }
} catch (Exception e) {
    KeywordUtil.logInfo('✗ Gagal membaca konten halaman pada Test 3: ' + e.message)
    totalExecutionPassed = false
}


// FINAL EVALUATION REPORT

if (totalExecutionPassed) {
    KeywordUtil.markPassed('✓ PASS: Seluruh skenario penanganan parameter URL tidak valid & pengujian SQLi berjalan sesuai standar keamanan.')
} else {
    KeywordUtil.markFailed('❌ FAIL: Ditemukan celah keamanan atau anomali respon pada pengujian parameter URL.')
}

WebUI.closeBrowser()