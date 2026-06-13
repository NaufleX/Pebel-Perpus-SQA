import static com.kms.katalon.core.testobject.ObjectRepository.findTestObject
import com.kms.katalon.core.webui.keyword.WebUiBuiltInKeywords as WebUI

// 1. Open browser and log in with a regular 'User' account (Student email)
WebUI.openBrowser('http://localhost:8000/index.php?page=login')

// Fill email with valid PNJ student domain email
WebUI.setText(findTestObject('Object Repository/Page_Login/input_Email'), 'maulana.ibrahim.a@stu.pnj.ac.id')

// Fill password (minimum 8 characters, from database test data)
WebUI.setText(findTestObject('Object Repository/Page_Login/input_Password'), 'password123')

// Fill captcha - note the field name is "captcha" not "Captcha"
WebUI.setText(findTestObject('Object Repository/Page_Login/input_Captcha'), 'ABC123')

// Submit login
WebUI.click(findTestObject('Object Repository/Page_Login/btn_Submit'))

// Wait for dashboard to load
WebUI.waitForPageLoad(10)

// 2. Attempt to bypass and access the admin report route directly
WebUI.navigateToUrl('http://localhost/index.php?page=admin&action=laporan')

// Wait a moment for redirect
WebUI.delay(2)

// 3. Verify that the controller blocks access and redirects to dashboard
String currentUrl = WebUI.getUrl()
WebUI.verifyMatch(currentUrl, '.*page=dashboard.*', true)

WebUI.closeBrowser()