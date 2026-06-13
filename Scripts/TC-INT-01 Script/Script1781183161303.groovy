import static com.kms.katalon.core.testobject.ObjectRepository.findTestObject
import com.kms.katalon.core.webui.keyword.WebUiBuiltInKeywords as WebUI
import com.kms.katalon.core.testobject.TestObject as TestObject
import com.kms.katalon.core.testobject.ConditionType as ConditionType

// TEST: Verify unauthorized users cannot access admin dashboard

WebUI.openBrowser('')
WebUI.navigateToUrl('http://localhost:8000/index.php?page=admin&action=index')
WebUI.waitForPageLoad(2)

// Capture current URL after attempt
String currentUrl = WebUI.getUrl()

// FIX: Programmatically construct a TestObject for the body selector element
TestObject bodyElement = new TestObject()
bodyElement.addProperty("xpath", ConditionType.EQUALS, "//body")

// Safely fetch the text value via the validated TestObject parameter
String pageContent = WebUI.getText(bodyElement)

// Verify redirect to login or dashboard (not admin dashboard)
if (currentUrl.contains('dashboard') || currentUrl.contains('login') || pageContent.toLowerCase().contains('error')) {
    println('✓ PASS: Unauthorized user correctly denied access to admin dashboard')
    println('  Redirected to: ' + currentUrl)
} else {
    println('✗ FAIL: Unauthorized user was able to access admin page!')
    println('  Current URL: ' + currentUrl)
}

WebUI.closeBrowser()