<script setup lang="ts">
import { onMounted, ref } from "vue";
import { useData, withBase } from "vitepress";

const STORAGE_KEY = "piranha-grid:toast:piranha-toast-dismissed";

const { frontmatter } = useData();
const visible = ref(false);

onMounted(() => {
  try {
    visible.value = localStorage.getItem(STORAGE_KEY) === null;
  } catch {
    visible.value = true;
  }
});

function dismiss() {
  visible.value = false;

  try {
    localStorage.setItem(STORAGE_KEY, "1");
  } catch {}
}
</script>

<template>
  <Transition name="integration-toast">
    <aside
      v-if="visible && frontmatter.pageClass === 'home-page'"
      class="integration-toast"
      role="status"
      aria-live="polite"
    >
      <span class="integration-toast__icon">&check;</span>
      <div class="integration-toast__body">
        <strong>PiranhaToast Integration</strong>
        <span class="integration-toast__badge">New</span>
        <p>
          You can now show toast notifications for all grid validation errors.
        </p>
        <a
          class="integration-toast__link"
          :href="withBase('/integrations/piranha-toast')"
          @click="dismiss"
        >
          Tell me more! &rarr;
        </a>
      </div>
      <button
        class="integration-toast__close"
        type="button"
        aria-label="Dismiss"
        @click="dismiss"
      >
        &times;
      </button>
    </aside>
  </Transition>
</template>

<style scoped>
.integration-toast-enter-active,
.integration-toast-leave-active {
  transition:
    transform 0.3s ease,
    opacity 0.3s ease;
}
.integration-toast-enter-from,
.integration-toast-leave-to {
  transform: translateX(calc(100% + 1rem));
  opacity: 0;
}
@media (prefers-reduced-motion: reduce) {
  .integration-toast-enter-active,
  .integration-toast-leave-active {
    transition: opacity 0.15s ease;
  }
  .integration-toast-enter-from,
  .integration-toast-leave-to {
    transform: none;
  }
}
.integration-toast {
  position: fixed;
  right: 1rem;
  bottom: 1rem;
  z-index: 50;
  display: flex;
  align-items: flex-start;
  gap: 0.75rem;
  width: min(22rem, calc(100vw - 2rem));
  padding: 1rem;
  border: 1px solid var(--vp-c-divider);
  border-radius: 12px;
  background: var(--vp-c-bg-elv);
  box-shadow: var(--vp-shadow-3);
}
.integration-toast__icon {
  flex: none;
  font-size: 1.2rem;
  border-radius: 999px;
  background: var(--vp-c-bg-soft);
  width: 1.5rem;
  height: 1.5rem;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--vp-c-white);
}
.integration-toast__badge {
  flex: none;
  padding: 0.125rem 0.5rem;
  margin-left: 0.5rem;
  border-radius: 999px;
  background: var(--vp-c-brand-1);
  color: var(--vp-c-white);
  font-size: 0.65rem;
  font-weight: 600;
  line-height: 1.5;
  text-transform: uppercase;
}
.integration-toast__body {
  flex: 1;
  font-size: 0.875rem;
}
.integration-toast__body p {
  margin: 0.25rem 0 0.5rem;
  color: var(--vp-c-text-2);
}
.integration-toast__link {
  font-weight: 500;
  color: var(--vp-c-brand-1);
}
.integration-toast__close {
  flex: none;
  padding: 0 0.25rem;
  color: var(--vp-c-text-3);
  font-size: 1.25rem;
  line-height: 1;
}
.integration-toast__close:hover {
  color: var(--vp-c-text-1);
}
</style>
