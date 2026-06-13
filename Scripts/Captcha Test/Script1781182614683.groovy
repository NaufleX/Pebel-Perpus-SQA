import static com.kms.katalon.core.testobject.ObjectRepository.findTestObject
import com.kms.katalon.core.webui.keyword.WebUiBuiltInKeywords as WebUI
import groovy.json.JsonSlurper

// Helper function: Get CAPTCHA from backdoor test script
def String getCaptchaFromSession() {
	try {
		URL url = new URL('http://localhost:8000/temp/get_captcha_for_test.php')
		HttpURLConnection conn = (HttpURLConnection) url.openConnection()
		conn.setRequestMethod('GET')
		
		BufferedReader reader = new BufferedReader(new InputStreamReader(conn.getInputStream()))
		String jsonResponse = reader.readLine()
		reader.close()
		
		// Parse JSON payload response
		def slurper = new JsonSlurper()
		def response = slurper.parseText(jsonResponse)
		
		println('✓ CAPTCHA retrieved: ' + response.captcha)
		return response.captcha ?: ''
	} catch (Exception e) {
		println('✗ Error: ' + e.message)
		return ''
	}
}

// TEST EXECUTION FLOW: Admin Login with CAPTCHA
WebUI.openBrowser('')
WebUI.navigateToUrl('http://localhost:8000/index.php?page=login')
WebUI.waitForPageLoad(3)

// Fetch real-time CAPTCHA token bypass
String captcha = getCaptchaFromSession()
if (captcha.isEmpty()) {
	println('✗ CAPTCHA is empty - test execution aborted')
	WebUI.closeBrowser()
	return
}

// Populate login input fields
WebUI.setText(findTestObject('Object Repository/LoginPage_Email'), 'admin@pnj.ac.id')
WebUI.setText(findTestObject('Object Repository/LoginPage_Password'), 'password123')
WebUI.setText(findTestObject('Object Repository/LoginPage_Captcha'), captcha)

// Trigger authentication submit
WebUI.click(findTestObject('Object Repository/LoginPage_LoginButton'))
WebUI.waitForPageLoad(3)

// Route Validation Analysis
String currentUrl = WebUI.getUrl()
if (currentUrl.contains('admin') || currentUrl.contains('dashboard')) {
	println('✓ PASS: Login successful! Router redirected cleanly.')
} else {
	println('✗ FAIL: Login rejected. Current URL location is: ' + currentUrl)
}

WebUI.closeBrowser()