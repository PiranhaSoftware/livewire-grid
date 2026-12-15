import { defineVersionedConfig } from "@viteplus/versions";

export default defineVersionedConfig({
  title: "PiranhaGrid",
  description: "Small and powerful grid for Laravel Livewire",
  cleanUrls: true,
  appearance: "dark",
  head: [
    ["link", { rel: "icon", type: "image/svg+xml", href: "/favicon.svg" }],
    [
      "link",
      {
        rel: "icon",
        type: "image/png",
        sizes: "32x32",
        href: "/favicon-32.png",
      },
    ],
    [
      "link",
      {
        rel: "icon",
        type: "image/png",
        sizes: "16x16",
        href: "/favicon-16.png",
      },
    ],
  ],
  versionsConfig: {
    current: "master",
    latest: "v1.2",
    sources: "src",
    archive: "archive",
    versions: {
      "v1.2": { label: "v1.2" },
      "v1.1": { label: "v1.1" },
      "v1.0": { label: "v1.0" },
    },
    versionSwitcher: false,
  },
  themeConfig: {
    logo: { light: "/logo-light.svg", dark: "/logo.svg" },
    siteTitle: false,
    footer: {
      message:
        'Released under the <a href="https://github.com/PiranhaSoftware/livewire-grid/blob/master/LICENSE.md">MIT License</a>.',
      copyright: `Copyright © 2024-${new Date().getFullYear()} George Palmer`,
    },
    socialLinks: [
      {
        icon: "github",
        link: "https://github.com/PiranhaSoftware/livewire-grid",
      },
    ],
    search: { provider: "local" },
    nav: {
      root: [
        { text: "Home", link: "/" },
        { text: "Getting Started", link: "/getting-started/install" },
        { component: "VersionSwitcher" },
      ],
    },
    sidebar: [
      {
        text: "Getting Started",
        items: [
          { text: "Install", link: "/getting-started/install" },
          { text: "Upgrade", link: "/getting-started/upgrade" },
          { text: "Configure", link: "/getting-started/configure" },
          { text: "Dataset", link: "/getting-started/dataset" },
          { text: "Render", link: "/getting-started/render" },
        ],
      },
      {
        text: "Digging Deeper",
        items: [
          { text: "Columns", link: "/digging-deeper/columns" },
          { text: "Rows", link: "/digging-deeper/rows" },
          { text: "Sorting", link: "/digging-deeper/sorting" },
          { text: "Filtering", link: "/digging-deeper/filtering" },
          { text: "Search", link: "/digging-deeper/search" },
          { text: "Pagination", link: "/digging-deeper/pagination" },
          { text: "Actions", link: "/digging-deeper/actions" },
          { text: "Toolbar", link: "/digging-deeper/toolbar" },
          { text: "Security", link: "/digging-deeper/security" },
        ],
      },
      {
        text: "Themes",
        items: [
          { text: "Configure", link: "/themes/configure" },
          { text: "Semantic", link: "/themes/semantic" },
          { text: "Tailwind 4", link: "/themes/tailwind-4" },
          { text: "DaisyUI 5", link: "/themes/daisyui-5" },
          { text: "Flux 2", link: "/themes/flux-2" },
          { text: "Flowbite 4", link: "/themes/flowbite-4" },
          { text: "Bootstrap 6", link: "/themes/bootstrap-6" },
        ],
      },
      {
        text: "Integrations",
        items: [{ text: "PiranhaToast", link: "/integrations/piranha-toast" }],
      },
      {
        text: "Extending",
        items: [
          { text: "Concerns", link: "/extending/concerns" },
          { text: "Columns", link: "/extending/columns" },
          { text: "Labels", link: "/extending/labels" },
          { text: "Filters", link: "/extending/filters" },
          { text: "Themes", link: "/extending/themes" },
        ],
      },
    ],
    outline: [2, 3],
  },
});
