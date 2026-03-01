# Deep Analysis Checklist

Use this checklist before shipping BookEZ changes.

## 1) Scope and Impact

- Identify user role and page flow affected.
- Identify whether change touches one layer or multiple layers.
- Identify direct dependencies (controller-model-view-js-css-config).
- Identify adjacent features sharing the same model or endpoint.

## 2) Routing and Controller

- Confirm route uses expected `page` and `action`.
- Confirm controller session and role guards remain correct.
- Confirm request validation exists for all input paths.
- Confirm redirects and flash/alert behavior remain coherent.

## 3) Model and Data Rules

- Confirm model methods align with existing table/field naming.
- Confirm query filters preserve booking statuses and date constraints.
- Confirm write operations handle invalid states safely.
- Confirm no hidden regression in reports or list pagination logic.

## 4) View and Components

- Confirm required data variables are defined before rendering.
- Confirm reusable components still receive expected inputs.
- Confirm modal/forms preserve input names expected by controller.
- Confirm rendering paths for empty/error states still work.

## 5) JavaScript Contract

- Confirm element selectors (`id`, class, data attributes) still exist.
- Confirm AJAX URL and payload keys match controller expectations.
- Confirm JSON response handling supports error and success states.
- Confirm event listener setup avoids duplicate binding.

## 6) CSS and UI Behavior

- Confirm style changes are limited to intended pages/components.
- Confirm responsive behavior remains usable for modified pages.
- Confirm visual state classes referenced by JS still exist.
- Rebuild Tailwind output only if source pipeline inputs changed.

## 7) Security and Validation

- Validate server-side rules even if client-side validation exists.
- Validate upload constraints (type, size) when files are involved.
- Validate role-based access to admin and super-admin operations.
- Avoid exposing stack traces or sensitive config values.

## 8) Verification Commands

- Lint PHP syntax for touched files:
  - `php -l path/to/file.php`
- Rebuild stylesheet when needed:
  - `npm run build:css`
- Run additional command checks relevant to touched files.

## 9) Documentation Maintenance

- Update nearest `AGENTS.md` when responsibilities or files change.
- Update root `AGENTS.md` when adding top-level files/folders.
- Update `FLOW_FITUR.md` when feature mapping changes materially.
