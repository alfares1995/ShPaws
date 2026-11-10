<script lang="ts" setup>
import { useForm } from '@inertiajs/vue3'
import { Plus, Check, X } from 'lucide-vue-next'

const emit = defineEmits(['close', 'submit'])

const form = useForm({
    name: '',
    slug: '',
    description: '',
    is_active: true,
    sort_order: 0,
})

const submit = () => {
    form.post(route('admin.category.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset()
            emit('submit')
            emit('close')
        },
    })
}
</script>

<template>
    <form @submit.prevent="submit" class="space-y-4 p-1">
        <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wide mb-1.5">
                Category Name <span class="text-[#c8566b]">*</span>
            </label>
            <input
                v-model="form.name"
                type="text"
                required
                placeholder="e.g. Plush Toys, Chews, Ropes"
                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
            />
            <p v-if="form.errors.name" class="text-xs text-rose-500 mt-1">{{ form.errors.name }}</p>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wide mb-1.5">
                Description
            </label>
            <textarea
                v-model="form.description"
                rows="3"
                placeholder="Short description for this category..."
                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all resize-none"
            ></textarea>
        </div>

        <div class="grid grid-cols-2 gap-4 items-center">
            <div>
                <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wide mb-1.5">
                    Sort Order
                </label>
                <input
                    v-model="form.sort_order"
                    type="number"
                    placeholder="0"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
                />
            </div>

            <div class="pt-5">
                <label class="flex items-center gap-2.5 cursor-pointer">
                    <input
                        v-model="form.is_active"
                        type="checkbox"
                        class="w-4 h-4 rounded text-[#c8566b] focus:ring-[#c8566b] accent-[#c8566b]"
                    />
                    <span class="text-xs font-semibold text-gray-800 dark:text-neutral-200">Active Category</span>
                </label>
            </div>
        </div>

        <div class="pt-4 flex items-center justify-end gap-2 border-t border-gray-100 dark:border-neutral-800">
            <button
                @click="$emit('close')"
                type="button"
                class="px-4 py-2 rounded-xl border border-gray-200 dark:border-neutral-700 text-xs font-semibold text-gray-600 dark:text-neutral-400 hover:bg-gray-100 dark:hover:bg-neutral-800 transition-colors"
            >
                Cancel
            </button>
            <button
                type="submit"
                :disabled="form.processing"
                class="inline-flex items-center gap-1.5 bg-[#c8566b] hover:bg-[#b04860] disabled:bg-gray-400 text-white text-xs font-semibold px-5 py-2.5 rounded-xl transition-all shadow-sm active:scale-95"
            >
                <Plus class="w-3.5 h-3.5" />
                <span v-if="form.processing">Creating...</span>
                <span v-else>Create Category</span>
            </button>
        </div>
    </form>
</template>