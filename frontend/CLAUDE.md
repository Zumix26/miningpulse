# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

TailAdmin Vue is a Vue.js 3 admin dashboard template built with Tailwind CSS 4 and TypeScript. It provides a component library for building data-driven admin panels and dashboards.

**Tech Stack:**
- Vue 3 (Composition API & Options API)
- Vite (build tool)
- Tailwind CSS 4 (utility-first styling)
- TypeScript
- Vue Router 4

**Key Libraries:**
- ApexCharts (vue3-apexcharts) - Data visualization
- FullCalendar (@fullcalendar/vue3) - Calendar functionality
- JSVectorMap (vuevectormap) - Vector maps
- Flatpickr (vue-flatpickr-component) - Date/time picker
- Vuedraggable - Drag & drop
- Dropzone - File uploads

## Development Commands

```bash
# Install dependencies
npm install

# Start development server (default: http://localhost:5173)
npm run dev

# Type checking only (no build)
npm run type-check

# Build for production (runs type-check + build-only in parallel)
npm run build

# Build without type checking
npm run build-only

# Preview production build
npm run preview

# Lint and auto-fix
npm run lint

# Format code with Prettier
npm run format
```

## Architecture

### Application Entry & Providers

The app uses a provider pattern for global state management:

1. **Entry Point** (`src/main.ts`): Sets up Vue app, registers Vue Router and ApexCharts plugin
2. **Root Component** (`src/App.vue`): Wraps app in `ThemeProvider` and `SidebarProvider`
3. **Providers**:
   - `ThemeProvider` (`src/components/layout/ThemeProvider.vue`) - Theme switching (light/dark mode), persists to localStorage
   - `SidebarProvider` (`src/components/layout/SidebarProvider.vue`) - Sidebar state management

### Layout System

Two main layout components in `src/components/layout/`:

- **AdminLayout.vue**: Standard dashboard layout with sidebar, header, and backdrop
  - Applies responsive margins based on sidebar state (`isExpanded`, `isHovered`)
  - Main content area has max-width constraint and padding
- **FullScreenLayout.vue**: Minimal layout for auth pages and error pages

### State Management with Composables

Uses Vue 3 Composition API with provide/inject pattern (no Pinia despite README mention):

- **useSidebar** (`src/composables/useSidebar.ts`):
  - Manages sidebar expansion/collapse state
  - Handles mobile vs desktop behavior
  - Tracks active menu items and open submenus
  - Must be used within `SidebarProvider` ancestor

- **useTheme** (exported from `ThemeProvider.vue`):
  - Provides `isDarkMode` computed ref and `toggleTheme` function
  - Must be used within `ThemeProvider` ancestor

### Routing

Routes defined in `src/router/index.ts`:
- Uses `createWebHistory` mode
- Lazy-loaded components with `() => import()`
- Route meta includes `title` for dynamic page titles
- `beforeEach` hook sets document title with pattern: `Vue.js {title} | TailAdmin...`

### Component Organization

Components organized by feature in `src/components/`:

- `charts/` - Chart components (BarChart, LineChart)
- `common/` - Shared utilities (CommonGridShape, ComponentCard, CountDown, DropdownMenu, PageBreadcrumb, ThemeToggler, v-click-outside)
- `ecommerce/` - Dashboard-specific components (CustomerDemographic, EcommerceMetrics, MonthlySale, MonthlyTarget, RecentOrders, StatisticsChart)
- `forms/` - Form inputs and controls
- `layout/` - Core layout components (AdminLayout, AppHeader, AppSidebar, Backdrop, providers)
- `profile/` - User profile components
- `tables/` - Table components
- `ui/` - Generic UI elements

### Views Structure

Page views in `src/views/` organized by category:

- Root: `Ecommerce.vue` (default dashboard)
- `Auth/` - Authentication pages (Signin, Signup)
- `Chart/` - Chart demos (BarChart, LineChart)
- `Errors/` - Error pages (404, etc.)
- `Forms/` - Form examples
- `Others/` - Miscellaneous pages (Calendar, UserProfile)
- `Pages/` - Generic pages (BlankPage)
- `Tables/` - Table examples
- `UiElements/` - UI component demos

**Pattern**: Views import and compose components from `src/components/`, typically wrapping in `AdminLayout` or `FullScreenLayout`.

### Styling

Tailwind CSS 4 configuration in `src/assets/main.css`:
- Custom theme tokens defined using `@theme` directive
- Custom dark mode variant: `@custom-variant dark (&:is(.dark *))`
- Custom breakpoints: 2xsm (375px), xsm (425px), standard breakpoints, 3xl (2000px)
- Custom font: Outfit (Google Fonts)
- Brand color palette (brand-25 through brand-900)
- Custom text sizes (title-2xl through theme-xs)

Dark mode toggled by adding/removing `.dark` class on `document.documentElement`.

### Path Aliases

Configured in `vite.config.ts` and `tsconfig.json`:
- `@/` maps to `src/`
- Example: `import { useSidebar } from '@/composables/useSidebar'`

## Important Notes

- **No test infrastructure**: Project has no test files or testing framework configured
- **Mixed API styles**: Some components use Composition API (`<script setup>`), others use Options API
- **TypeScript**: Strict mode enabled, but not all components are fully typed (some use plain `<script>` tags)
- **No Pinia**: Despite README mentioning Pinia for state management, the project uses Vue 3's provide/inject pattern with composables