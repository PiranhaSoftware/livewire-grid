<script setup lang="ts">
type Tag = { text: string; style: "primary" | "secondary" | "ghost" };
type User = { id: number; name: string; tags: Tag[]; joined: string };

const cruncher: Tag = { text: "Cruncher", style: "primary" };
const shredder: Tag = { text: "Shredder", style: "secondary" };
const gnasher: Tag = { text: "Gnasher", style: "danger" };
const gnawer: Tag = { text: "Gnawer", style: "ghost" };

const all: User[] = [
  { id: 1, name: "Sydney Swimey", tags: [cruncher], joined: "Nov 28, 2026" },
  {
    id: 2,
    name: "Beatrice Crunchworth",
    tags: [shredder, gnawer],
    joined: "Nov 14, 2026",
  },
  { id: 3, name: "Bitey Davis", tags: [gnawer], joined: "Oct 30, 2026" },
  { id: 4, name: "Donny Chomp", tags: [shredder], joined: "Oct 02, 2026" },
  { id: 5, name: "Rico Razorfin", tags: [cruncher], joined: "Sep 19, 2026" },
  { id: 6, name: "Gilly Joel", tags: [gnawer], joined: "Sep 11, 2026" },
];

const search: User[] = [
  { id: 1, name: "Rafael Redbelly", tags: [cruncher], joined: "Nov 28, 2026" },
  { id: 5, name: "Rico Razorfin", tags: [cruncher], joined: "Sep 19, 2026" },
  {
    id: 9,
    name: "Fin Diesel",
    tags: [gnasher, cruncher],
    joined: "Aug 08, 2026",
  },
  { id: 14, name: "Crunchy Rogers", tags: [cruncher], joined: "Jul 02, 2026" },
  {
    id: 17,
    name: "Gnash Gordon",
    tags: [cruncher, gnawer],
    joined: "Jun 14, 2026",
  },
  { id: 23, name: "Munch Ado", tags: [cruncher], joined: "May 30, 2026" },
];

const page2: User[] = [
  { id: 7, name: "Gill Bates", tags: [shredder], joined: "Sep 03, 2026" },
  { id: 8, name: "Noam Chompsky", tags: [gnawer], joined: "Aug 21, 2026" },
  {
    id: 9,
    name: "Fin Diesel",
    tags: [cruncher, shredder],
    joined: "Aug 08, 2026",
  },
  { id: 10, name: "Snappy Gilmore", tags: [gnawer], joined: "Jul 25, 2026" },
  { id: 11, name: "Jaws Smith", tags: [shredder], joined: "Jul 11, 2026" },
  {
    id: 12,
    name: "Sharkira",
    tags: [gnasher, gnawer],
    joined: "Jun 27, 2026",
  },
];

const variants = ["v-all", "v-search", "v-page2"];
const rows = all.map((_, i) => [all[i], search[i], page2[i]]);

const sortIcon = "m8 15 4 4 4-4m0-6-4-4-4 4";
const descIcon = "m8 10 4 4 4-4";
const filterIcon =
  "M18.796 4H5.204a1 1 0 0 0-.753 1.659l5.302 6.058a1 1 0 0 1 .247.659v4.874a.5.5 0 0 0 .2.4l3 2.25a.5.5 0 0 0 .8-.4v-7.124a1 1 0 0 1 .247-.659l5.302-6.059c.566-.646.106-1.658-.753-1.658Z";
</script>

<template>
  <div class="pg-demo" aria-hidden="true">
    <!-- toolbar -->
    <div class="toolbar">
      <div class="btn">
        <svg class="icon toggle-icon" viewBox="0 0 24 24">
          <path
            fill="none"
            stroke="currentColor"
            stroke-linecap="round"
            stroke-width="2"
            :d="filterIcon"
          />
        </svg>
      </div>
      <div class="input search">
        <span class="placeholder">Search</span>
        <span class="typing">cruncher</span>
        <span class="caret-wrap"><span class="caret"></span></span>
      </div>
    </div>

    <!-- table -->
    <div class="outer">
      <table>
        <thead>
          <tr>
            <th>
              <span class="sort">
                #
                <svg class="icon" viewBox="0 0 24 24">
                  <path
                    stroke="currentColor"
                    fill="none"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    :d="sortIcon"
                  />
                </svg>
              </span>
            </th>
            <th>
              <span class="sort">
                Name
                <svg class="icon" viewBox="0 0 24 24">
                  <path
                    stroke="currentColor"
                    fill="none"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    :d="sortIcon"
                  />
                </svg>
              </span>
            </th>
            <th>Roles</th>
            <th>
              <span class="sort">
                Joined
                <svg class="icon desc" viewBox="0 0 24 24">
                  <path
                    stroke="currentColor"
                    fill="none"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    :d="descIcon"
                  />
                </svg>
              </span>
            </th>
          </tr>
          <tr class="filters">
            <td></td>
            <td><div class="input">Name</div></td>
            <td><div class="input">Roles</div></td>
            <td><div class="input">Joined</div></td>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(users, i) in rows" :key="i" :style="{ '--i': i }">
            <td>
              <div class="stack">
                <span
                  v-for="(user, s) in users"
                  :key="s"
                  class="v"
                  :class="variants[s]"
                  >{{ user.id }}</span
                >
              </div>
            </td>
            <td>
              <div class="stack">
                <span
                  v-for="(user, s) in users"
                  :key="s"
                  class="v"
                  :class="variants[s]"
                  >{{ user.name }}</span
                >
              </div>
            </td>
            <td>
              <div class="stack">
                <span
                  v-for="(user, s) in users"
                  :key="s"
                  class="v"
                  :class="variants[s]"
                >
                  <span class="tags">
                    <span
                      v-for="tag in user.tags"
                      :key="tag.text"
                      class="tag"
                      :class="tag.style"
                      >{{ tag.text }}</span
                    >
                  </span>
                </span>
              </div>
            </td>
            <td>
              <div class="stack">
                <span
                  v-for="(user, s) in users"
                  :key="s"
                  class="v"
                  :class="variants[s]"
                  >{{ user.joined }}</span
                >
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- pagination -->
    <div class="pagination">
      <p class="counts">
        <span class="count-all"
          >Showing <b>1</b> to <b>6</b> of <b>42</b> results</span
        >
        <span class="count-search"
          >Showing <b>1</b> to <b>6</b> of <b>12</b> results</span
        >
        <span class="count-page2"
          >Showing <b>7</b> to <b>12</b> of <b>42</b> results</span
        >
      </p>
      <div>
        <span class="btn">«</span>
        <span class="btn current page1">1</span>
        <span class="btn page2">2</span>
        <span class="btn">3</span>
        <span class="btn">»</span>
      </div>
    </div>
  </div>
</template>

<style scoped>
/*
 * One 20s loop. The sequence (percentages of the loop):
 *   0%   filter row hidden, page 1
 *   5%   type "cruncher" into the search
 *   21%  results load
 *   40%  search is cleared, 42% page 1 loads again
 *   54%  click page 2, page 2 loads
 *   70%  filter row opens, 85% filter row closes
 *   94%  back to page 1, ready to loop
 */
.pg-demo {
  --grid-100: light-dark(
    oklch(98% 0.003 247.858),
    color-mix(in srgb, #000 15%, var(--brand-deeper))
  );
  --grid-200: light-dark(oklch(96% 0.007 247.896), var(--brand-deep));
  --grid-300: light-dark(
    oklch(92% 0.013 255.508),
    color-mix(in srgb, #fff 5%, var(--brand-deep))
  );
  --grid-content: light-dark(oklch(20% 0.042 265.755), var(--brand-blue-50));
  --grid-primary: var(--brand-orange-600);
  --grid-primary-content: #fff;
  --grid-secondary: var(--brand-blue-600);
  --grid-secondary-content: #fff;
  --loop: 20s;

  width: 100%;
  padding: 16px;
  border-radius: 8px;
  color: var(--grid-content);
  font-size: 12px;
  line-height: 1.4;
  text-align: left;
  user-select: none;
  pointer-events: none;
  overflow: hidden;
}

/* toolbar */
.toolbar {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 16px;
}
.btn {
  display: inline-block;
  padding: 8px 12px;
  border: 1px solid transparent;
  border-radius: 4px;
  background: var(--grid-200);
  color: var(--grid-content);
  font-size: 12px;
}
.btn .icon {
  display: block;
}
.icon {
  width: 16px;
  height: 16px;
  color: var(--grid-content);
}
.icon.desc {
  color: light-dark(var(--brand-blue-700), var(--brand-orange-400));
}
.toggle-icon {
  animation: demo-toggle var(--loop) infinite;
}
.input {
  display: flex;
  align-items: center;
  height: 34px;
  padding: 0 10px;
  border: 1px solid var(--grid-300);
  border-radius: 4px;
  background: var(--grid-100);
  color: color-mix(in oklab, var(--grid-content) 50%, transparent);
  font-size: 13px;
  white-space: nowrap;
}
.search {
  position: relative;
  width: 200px;
  margin-left: auto;
}
.placeholder {
  position: absolute;
  animation: demo-placeholder var(--loop) infinite;
}
.typing {
  display: inline-block;
  width: 0;
  overflow: hidden;
  color: var(--grid-content);
  font-family: var(--vp-font-family-mono);
  font-size: 12px;
  animation: demo-type var(--loop) infinite;
}
.caret-wrap {
  display: inline-block;
  opacity: 0;
  animation: demo-caret-visible var(--loop) infinite;
}
.caret {
  display: block;
  width: 2px;
  height: 16px;
  background: var(--grid-content);
  animation: demo-caret 0.8s step-end infinite;
}

/* table */
.outer {
  overflow: hidden;
  border-radius: 4px;
  background: color-mix(in oklab, var(--grid-300) 20%, transparent);
  outline: 1px solid var(--grid-300);
}
table {
  display: table;
  width: 100%;
  margin: 0;
  border-collapse: collapse;
  font-size: 14px;
}
th,
td {
  padding: 12px 16px;
  border: 0;
  background: transparent;
  text-align: left;
  white-space: nowrap;
}
thead {
  border-bottom: 1px solid var(--grid-300);
  background: var(--grid-200);
}
th {
  font-weight: 500;
}
.sort {
  display: flex;
  align-items: center;
  gap: 4px;
}

.filters {
  background: var(--grid-100);
}
.filters td {
  padding: 8px 16px;
  animation: demo-filter-cell var(--loop) infinite;
}
.filters .input {
  max-width: 160px;
  overflow: hidden;
  animation: demo-filter-input var(--loop) infinite;
}

tbody tr {
  border-top: 1px solid var(--grid-300);
  animation: demo-dim var(--loop) infinite both;
  animation-delay: calc(var(--i) * 0.1s);
}
tbody tr:first-child {
  border-top: 0;
}
.stack {
  display: grid;
}
.v {
  grid-area: 1 / 1;
  opacity: 0;
  animation-duration: var(--loop);
  animation-iteration-count: infinite;
  animation-fill-mode: both;
  animation-delay: calc(var(--i) * 0.1s);
}
.v-all {
  opacity: 1;
  animation-name: demo-v-all;
}
.v-search {
  animation-name: demo-v-search;
}
.v-page2 {
  animation-name: demo-v-page2;
}

/* tags */
.tags {
  display: inline-flex;
  flex-wrap: nowrap;
  margin: -2px;
}
.tag {
  margin: 2px;
  padding: 2px 4px;
  border-radius: 4px;
  font-size: 12px;
  white-space: nowrap;
}
.tag.primary {
  background: var(--grid-primary);
  color: var(--grid-primary-content);
}
.tag.secondary {
  background: var(--grid-secondary);
  color: var(--grid-secondary-content);
}
.tag.danger {
  background: #e7000b;
  color: #fff;
}
.tag.ghost {
  background: var(--grid-300);
  color: var(--grid-content);
}

/* pagination */
.pagination {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  margin-top: 16px;
}
@media (max-width: 480px) {
  .pagination {
    align-items: flex-start;
    flex-direction: column;
  }
}
.counts {
  display: grid;
  margin: 0;
  font-weight: 600;
  opacity: 0.8;
}
.counts span {
  grid-area: 1 / 1;
}
.count-all {
  animation: demo-count-all var(--loop) infinite;
}
.count-search {
  opacity: 0;
  animation: demo-count-search var(--loop) infinite;
}
.count-page2 {
  opacity: 0;
  animation: demo-count-page2 var(--loop) infinite;
}
.pagination .btn {
  margin-left: 2px;
}
.pagination .btn.current {
  background: var(--grid-primary);
  color: var(--grid-primary-content);
}
.pagination .page1 {
  animation: demo-page1 var(--loop) infinite;
}
.pagination .page2 {
  animation: demo-page2-btn var(--loop) infinite;
}

/* keyframes: search */
@keyframes demo-placeholder {
  0%,
  4% {
    opacity: 1;
  }
  5%,
  42% {
    opacity: 0;
  }
  43%,
  100% {
    opacity: 1;
  }
}
@keyframes demo-type {
  0%,
  5% {
    width: 0;
    animation-timing-function: steps(8, end);
  }
  20%,
  40% {
    width: 8ch;
    animation-timing-function: steps(8, end);
  }
  42%,
  100% {
    width: 0;
  }
}
@keyframes demo-caret-visible {
  0%,
  4% {
    opacity: 0;
  }
  5%,
  42% {
    opacity: 1;
  }
  43%,
  100% {
    opacity: 0;
  }
}
@keyframes demo-caret {
  50% {
    opacity: 0;
  }
}

/*
 * keyframes: row loads. Loads start at 21% (search), 42% (clear), 54% (page 2)
 * and 94% (back to page 1). Each one: dim 1%, fade out 0.75%, fade in 0.75%,
 * undim 1%.
 */
@keyframes demo-dim {
  0%,
  21% {
    opacity: 1;
  }
  22%,
  23.5% {
    opacity: 0.5;
  }
  24.5%,
  42% {
    opacity: 1;
  }
  43%,
  44.5% {
    opacity: 0.5;
  }
  45.5%,
  54% {
    opacity: 1;
  }
  55%,
  56.5% {
    opacity: 0.5;
  }
  57.5%,
  94% {
    opacity: 1;
  }
  95%,
  96.5% {
    opacity: 0.5;
  }
  97.5%,
  100% {
    opacity: 1;
  }
}
@keyframes demo-v-all {
  0%,
  22% {
    opacity: 1;
  }
  22.75%,
  43.75% {
    opacity: 0;
  }
  44.5%,
  55% {
    opacity: 1;
  }
  55.75%,
  95.75% {
    opacity: 0;
  }
  96.5%,
  100% {
    opacity: 1;
  }
}
@keyframes demo-v-search {
  0%,
  22.75% {
    opacity: 0;
  }
  23.5%,
  43% {
    opacity: 1;
  }
  43.75%,
  100% {
    opacity: 0;
  }
}
@keyframes demo-v-page2 {
  0%,
  55.75% {
    opacity: 0;
  }
  56.5%,
  95% {
    opacity: 1;
  }
  95.75%,
  100% {
    opacity: 0;
  }
}

/* keyframes: filter row */
@keyframes demo-toggle {
  0%,
  69% {
    color: var(--grid-content);
  }
  70%,
  88% {
    color: light-dark(var(--brand-blue-800), var(--brand-orange-500));
  }
  89%,
  100% {
    color: var(--grid-content);
  }
}
@keyframes demo-filter-cell {
  0%,
  70% {
    padding-block: 0;
  }
  74%,
  85% {
    padding-block: 8px;
  }
  89%,
  100% {
    padding-block: 0;
  }
}
@keyframes demo-filter-input {
  0%,
  70% {
    height: 0;
    opacity: 0;
    border-width: 0;
  }
  74%,
  85% {
    height: 34px;
    opacity: 1;
    border-width: 1px;
  }
  89%,
  100% {
    height: 0;
    opacity: 0;
    border-width: 0;
  }
}

/* keyframes: pagination */
@keyframes demo-count-all {
  0%,
  22.7% {
    opacity: 1;
  }
  22.75%,
  43.7% {
    opacity: 0;
  }
  43.75%,
  55.7% {
    opacity: 1;
  }
  55.75%,
  95.7% {
    opacity: 0;
  }
  95.75%,
  100% {
    opacity: 1;
  }
}
@keyframes demo-count-search {
  0%,
  22.7% {
    opacity: 0;
  }
  22.75%,
  43.7% {
    opacity: 1;
  }
  43.75%,
  100% {
    opacity: 0;
  }
}
@keyframes demo-count-page2 {
  0%,
  55.7% {
    opacity: 0;
  }
  55.75%,
  95.7% {
    opacity: 1;
  }
  95.75%,
  100% {
    opacity: 0;
  }
}
@keyframes demo-page1 {
  0%,
  53.9% {
    background: var(--grid-primary);
    color: var(--grid-primary-content);
  }
  54%,
  93.9% {
    background: var(--grid-200);
    color: var(--grid-content);
  }
  94%,
  100% {
    background: var(--grid-primary);
    color: var(--grid-primary-content);
  }
}
@keyframes demo-page2-btn {
  0%,
  53.9% {
    background: var(--grid-200);
    color: var(--grid-content);
  }
  54%,
  93.9% {
    background: var(--grid-primary);
    color: var(--grid-primary-content);
  }
  94%,
  100% {
    background: var(--grid-200);
    color: var(--grid-content);
  }
}

/* Reduced motion: show a static first frame */
@media (prefers-reduced-motion: reduce) {
  .pg-demo *,
  .pg-demo *::before,
  .pg-demo *::after {
    animation: none !important;
  }
  .filters {
    display: none;
  }
  .placeholder {
    opacity: 1;
  }
}
</style>

<style>
.VPHero .image {
  margin: 0 !important;
}
.VPHero .image-container {
  width: 100% !important;
  height: auto !important;
  transform: none !important;
}
@media (min-width: 960px) {
  .VPHero .image {
    max-width: 560px;
  }
}
@media (max-width: 959px) {
  .VPHero .container {
    display: flex;
    flex-direction: column-reverse;
  }
  .VPHero .image {
    margin-bottom: 32px !important;
  }
}
</style>
