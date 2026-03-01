## Overview
This `controller` folder contains PHP controller files that appear to organize request handling for core application areas such as authentication, account management, booking, dashboard, profile, and admin workflows. Based on the file set, this folder is likely part of an MVC-style web application layer that coordinates user input, business logic calls, and response rendering/redirects. The controllers are separated by feature domain, which supports clearer ownership and maintainability.  
The provided context includes file names only; method-level and import-level details were not provided, so symbol-level documentation is limited to verified file presence.

## Key Components
- **AdminController.php**: Controller file dedicated to administrative functionality. It represents the admin-facing entry point in this folder’s structure. **Key classes/functions:** not available in the provided code context.

- **AkunController.php**: Controller file for account-related flows (`akun`). It likely groups account operations into one module within the controller layer. **Key classes/functions:** not available in the provided code context.

- **BookingController.php**: Controller file for booking-related request handling. It is the booking domain boundary in this folder’s organization. **Key classes/functions:** not available in the provided code context.

- **DashboardController.php**: Controller file for dashboard-facing endpoints/views. It likely coordinates data shown on the main dashboard area. **Key classes/functions:** not available in the provided code context.

- **LoginController.php**: Controller file for login/authentication entry flow. It is part of the authentication surface in this folder. **Key classes/functions:** not available in the provided code context.

- **ProfileController.php**: Controller file for profile management interactions. It likely handles user profile display/update routing at the controller layer. **Key classes/functions:** not available in the provided code context.

- **RegisterController.php**: Controller file for registration/signup flow handling. It complements `LoginController.php` in the authentication lifecycle. **Key classes/functions:** not available in the provided code context.

---

## 📝 Maintenance Instructions
**When making changes to this folder, please update this AGENTS.md file:**
- Add new files to the Key Components section
- Update descriptions if file responsibilities change significantly
- Document new sub-folders when they are added
- Keep the overview current with architectural changes

This documentation helps future developers (and AI agents) understand the codebase quickly.