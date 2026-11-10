<script lang="ts" setup>
import { ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import { Plus, Upload, X } from 'lucide-vue-next'

const emit = defineEmits(['close', 'submit'])

const form = useForm({
    name: '',
    description: '',
    logo: null as File | null,
    website: '',
    is_active: true,
})

const logoPreview = ref<string | null>(null)

const handleLogoChange = (e: Event) => {
    const target = e.target as HTMLInputElement
    if (target.files && target.files.length > 0) {
        const file = target.files[0]
        form.logo = file
        logoPreview.value = URL.createObjectURL(file)
    }
}

const removeLogo = () => {
    form.logo = null
    logoPreview.value = null
}

const submit = () => {
    form.post(route('admin.brands.store'), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            form.reset()
            logoPreview.value = null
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
                Brand Name <span class="text-[#c8566b]">*</span>
            </label>
            <input
                v-model="form.name"
                type="text"
                required
                placeholder="e.g. KONG, Chuckit!, PawJoy"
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
                rows="2"
                placeholder="Brand story or details..."
                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all resize-none"
            ></textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wide mb-1.5">
                Website URL
            </label>
            <input
                v-model="form.website"
                type="url"
                placeholder="https://brandwebsite.com"
                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
            />
        </div>

        <!-- Logo Upload -->
        <div>
            <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wide mb-1.5">
                Brand Logo
            </label>
            <div v-if="logoPreview" class="flex items-center gap-3 mb-2 p-2 rounded-xl border border-rose-100 dark:border-neutral-700 bg-[#fdf7f8]/50 dark:bg-neutral-800/50">
                <img :src="logoPreview" class="w-12 h-12 object-contain rounded-lg bg-white dark:bg-neutral-900 p-1 border" />
                <span class="text-xs text-gray-600 dark:text-neutral-300 font-medium">New logo selected</span>
                <button @click="removeLogo" type="button" class="ml-auto text-xs text-rose-600 hover:underline">Remove</button>
            </div>
            <label v-else class="border border-dashed border-rose-200 dark:border-neutral-700 hover:border-[#c8566b] rounded-xl p-3 text-center block cursor-pointer bg-[#fdf7f8]/30 dark:bg-neutral-800/30">
                <Upload class="w-4 h-4 mx-auto mb-1 text-[#c8566b]" />
                <span class="text-xs text-gray-600 dark:text-neutral-300">Click to upload brand logo image</span>
                <input @change="handleLogoChange" type="file" accept="image/*" class="hidden" />
            </label>
        </div>

        <div class="pt-2">
            <label class="flex items-center gap-2.5 cursor-pointer">
                <input
                    v-model="form.is_active"
                    type="checkbox"
                    class="w-4 h-4 rounded text-[#c8566b] focus:ring-[#c8566b] accent-[#c8566b]"
                />
                <span class="text-xs font-semibold text-gray-800 dark:text-neutral-200">Active Brand</span>
            </label>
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
                <span v-else>Create Brand</span>
            </button>
        </div>
    </form>
</template>