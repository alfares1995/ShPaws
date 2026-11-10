<script setup lang="ts">
import { ref, computed } from 'vue'
import { Link, router, useForm, Head } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import {
    ArrowLeft,
    Upload,
    Trash2,
    Eye,
    Package,
    DollarSign,
    Layers,
    Image as ImageIcon,
    Sparkles,
    Save
} from 'lucide-vue-next'

const props = defineProps<{
    product: any;
    categories: Array<{ id: number | string; name: string }>;
    brands: Array<{ id: number | string; name: string }>;
    attributes?: Array<any>;
    errors?: Record<string, string>;
}>()

const breadcrumbs = [
    { title: 'Admin Dashboard', href: '/admin/dashboard' },
    { title: 'Products', href: '/admin/product' },
    { title: `Edit: ${props.product.name}`, href: '' },
]

const form = useForm({
    name: props.product.name || '',
    description: props.product.description || '',
    short_description: props.product.short_description || '',
    sku: props.product.sku || '',
    price: props.product.price || '',
    compare_price: props.product.compare_price || '',
    cost_price: props.product.cost_price || '',
    stock_quantity: props.product.stock_quantity ?? 0,
    min_stock_level: props.product.min_stock_level ?? 5,
    track_stock: Boolean(props.product.track_stock),
    weight: props.product.weight || '',
    dimensions: props.product.dimensions || '',
    brand_id: props.product.brand_id || '',
    meta_title: props.product.meta_title || '',
    meta_description: props.product.meta_description || '',
    is_active: Boolean(props.product.is_active),
    is_featured: Boolean(props.product.is_featured),
    is_digital: Boolean(props.product.is_digital),
    category_ids: props.product.categories?.map((cat: any) => cat.id) || [],
    attributes: props.product.attribute_values?.reduce((acc: any, attr: any) => {
        acc[attr.product_attribute_id] = attr.value
        return acc
    }, {}) || {},
})

interface NewImage {
    file: File;
    preview: string;
    alt_text: string;
    is_primary: boolean;
}

const newImages = ref<NewImage[]>([])

const handleImageUpload = (event: Event) => {
    const target = event.target as HTMLInputElement
    if (!target.files) return

    Array.from(target.files).forEach((file) => {
        if (file.type.startsWith('image/')) {
            const preview = URL.createObjectURL(file)
            newImages.value.push({
                file,
                preview,
                alt_text: '',
                is_primary: newImages.value.length === 0 && (!props.product.images || props.product.images.length === 0),
            })
        }
    })
    target.value = ''
}

const removeNewImage = (index: number) => {
    newImages.value.splice(index, 1)
}

const setPrimaryNewImage = (index: number) => {
    newImages.value.forEach((img, i) => {
        img.is_primary = i === index
    })
}

const deleteExistingImage = (imageId: number) => {
    if (confirm('Delete this image permanently?')) {
        router.delete(route('admin.product.image.destroy', { product: props.product.id, image: imageId }), {
            preserveScroll: true,
        })
    }
}

const toggleCategory = (id: number | string) => {
    const idx = form.category_ids.indexOf(id)
    if (idx > -1) {
        form.category_ids.splice(idx, 1)
    } else {
        form.category_ids.push(id)
    }
}

const getImageUrl = (path: string) => {
    if (!path) return ''
    return path.startsWith('http') ? path : `/storage/${path}`
}

const submit = () => {
    form.transform((data) => ({
        ...data,
        _method: 'put',
        images: newImages.value.map(img => ({
            image_path: img.file,
            alt_text: img.alt_text,
            is_primary: img.is_primary,
        })),
    })).post(route('admin.product.update', props.product.id), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            newImages.value = []
        },
    })
}

const deleteProduct = () => {
    if (confirm(`Permanently delete "${props.product.name}"? This action cannot be undone.`)) {
        router.delete(route('admin.product.destroy', props.product.id))
    }
}
</script>

<template>
    <Head :title="`Edit ${product.name}`" />

    <AdminLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 md:p-8 space-y-6 max-w-5xl mx-auto w-full bg-[#fdf7f8]/50 dark:bg-neutral-950/40 min-h-screen">

            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <Link
                        :href="route('admin.product.index')"
                        class="p-2 rounded-xl border border-rose-200/70 dark:border-neutral-700 bg-white dark:bg-neutral-900 text-gray-600 dark:text-neutral-300 hover:text-[#c8566b] dark:hover:text-rose-400 transition-colors shadow-sm"
                    >
                        <ArrowLeft class="w-4 h-4" />
                    </Link>
                    <div>
                        <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white" style="font-family:'Playfair Display',serif;">
                            Edit Product
                        </h1>
                        <p class="text-xs text-gray-500 dark:text-neutral-400">
                            Updating: <span class="font-semibold text-gray-800 dark:text-neutral-200">{{ product.name }}</span> (ID #{{ product.id }})
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <Link
                        :href="route('admin.product.show', { id: product.id })"
                        class="p-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 text-gray-600 dark:text-neutral-300 hover:text-[#c8566b] transition-colors"
                        title="Preview Details"
                    >
                        <Eye class="w-4 h-4" />
                    </Link>
                    <button
                        @click="deleteProduct"
                        type="button"
                        class="p-2.5 rounded-xl border border-rose-200 dark:border-rose-900/60 bg-white dark:bg-neutral-900 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-neutral-800 transition-colors"
                        title="Delete Product"
                    >
                        <Trash2 class="w-4 h-4" />
                    </button>
                    <button
                        @click="submit"
                        :disabled="form.processing"
                        type="button"
                        class="inline-flex items-center gap-2 bg-[#c8566b] hover:bg-[#b04860] disabled:bg-gray-400 text-white text-xs font-semibold px-5 py-2.5 rounded-xl transition-all shadow-sm shadow-rose-200 dark:shadow-none active:scale-95"
                    >
                        <Save class="w-4 h-4" />
                        <span v-if="form.processing">Saving...</span>
                        <span v-else>Update Product</span>
                    </button>
                </div>
            </div>

            <!-- Main Form Cards -->
            <form @submit.prevent="submit" class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

                <!-- Left 2 Cols: Details -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Basic Information Card -->
                    <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm space-y-4">
                        <div class="flex items-center gap-2 pb-3 border-b border-rose-100/50 dark:border-neutral-800 text-xs font-bold uppercase tracking-wider text-[#c8566b] dark:text-rose-400">
                            <Package class="w-4 h-4" />
                            <span>Product Information</span>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wide mb-1.5">
                                Product Name <span class="text-[#c8566b]">*</span>
                            </label>
                            <input
                                v-model="form.name"
                                type="text"
                                required
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
                            />
                            <p v-if="form.errors.name" class="text-xs text-rose-500 mt-1">{{ form.errors.name }}</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wide mb-1.5">
                                    SKU
                                </label>
                                <input
                                    v-model="form.sku"
                                    type="text"
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
                                />
                                <p v-if="form.errors.sku" class="text-xs text-rose-500 mt-1">{{ form.errors.sku }}</p>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wide mb-1.5">
                                    Brand
                                </label>
                                <select
                                    v-model="form.brand_id"
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all cursor-pointer"
                                >
                                    <option value="">No Brand Assigned</option>
                                    <option v-for="b in brands" :key="b.id" :value="b.id">{{ b.name }}</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wide mb-1.5">
                                Short Summary / Tagline
                            </label>
                            <input
                                v-model="form.short_description"
                                type="text"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
                            />
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wide mb-1.5">
                                Full Description
                            </label>
                            <textarea
                                v-model="form.description"
                                rows="5"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all resize-y"
                            ></textarea>
                        </div>
                    </div>

                    <!-- Images Card -->
                    <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-rose-100/50 dark:border-neutral-800 text-xs font-bold uppercase tracking-wider text-[#c8566b] dark:text-rose-400">
                            <div class="flex items-center gap-2">
                                <ImageIcon class="w-4 h-4" />
                                <span>Product Photos</span>
                            </div>
                        </div>

                        <!-- Existing Images -->
                        <div v-if="product.images && product.images.length > 0">
                            <p class="text-xs font-semibold text-gray-600 dark:text-neutral-400 mb-2">Current Photos</p>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <div
                                    v-for="img in product.images"
                                    :key="img.id"
                                    class="relative group rounded-xl overflow-hidden border border-rose-100 dark:border-neutral-700 bg-gray-50 dark:bg-neutral-800 aspect-square"
                                >
                                    <img :src="getImageUrl(img.image_path)" class="w-full h-full object-cover" />
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center p-2">
                                        <button
                                            @click="deleteExistingImage(img.id)"
                                            type="button"
                                            class="p-1.5 rounded-lg bg-rose-600 text-white hover:bg-rose-700 transition-colors shadow"
                                            title="Delete Image"
                                        >
                                            <Trash2 class="w-4 h-4" />
                                        </button>
                                    </div>
                                    <span
                                        v-if="img.is_primary"
                                        class="absolute top-1.5 left-1.5 bg-[#c8566b] text-white text-[9px] font-bold px-1.5 py-0.5 rounded shadow"
                                    >
                                        Primary
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Upload More Images -->
                        <div class="pt-2">
                            <p class="text-xs font-semibold text-gray-600 dark:text-neutral-400 mb-2">Upload New Photos</p>
                            <label class="border-2 border-dashed border-rose-200 dark:border-neutral-700 hover:border-[#c8566b] rounded-2xl p-5 text-center block cursor-pointer transition-colors bg-[#fdf7f8]/50 dark:bg-neutral-800/30">
                                <Upload class="w-6 h-6 text-[#c8566b] dark:text-rose-400 mx-auto mb-1 opacity-80" />
                                <p class="text-xs font-semibold text-gray-800 dark:text-neutral-200">Click to choose images to add</p>
                                <input @change="handleImageUpload" type="file" multiple accept="image/*" class="hidden" />
                            </label>
                        </div>

                        <!-- New Images Previews -->
                        <div v-if="newImages.length > 0" class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                            <div
                                v-for="(img, idx) in newImages"
                                :key="idx"
                                class="relative group rounded-xl overflow-hidden border border-rose-100 dark:border-neutral-700 bg-gray-50 dark:bg-neutral-800 aspect-square"
                            >
                                <img :src="img.preview" class="w-full h-full object-cover" />
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-between p-2">
                                    <div class="flex justify-end">
                                        <button @click="removeNewImage(idx)" type="button" class="p-1 rounded bg-rose-600 text-white">
                                            <Trash2 class="w-3.5 h-3.5" />
                                        </button>
                                    </div>
                                    <button
                                        @click="setPrimaryNewImage(idx)"
                                        type="button"
                                        class="text-[10px] font-bold px-2 py-1 rounded text-center"
                                        :class="img.is_primary ? 'bg-[#c8566b] text-white' : 'bg-white/80 text-gray-800 hover:bg-white'"
                                    >
                                        {{ img.is_primary ? '★ Primary' : 'Set Primary' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing & Inventory Card -->
                    <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm space-y-4">
                        <div class="flex items-center gap-2 pb-3 border-b border-rose-100/50 dark:border-neutral-800 text-xs font-bold uppercase tracking-wider text-[#c8566b] dark:text-rose-400">
                            <DollarSign class="w-4 h-4" />
                            <span>Pricing & Inventory</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wide mb-1.5">
                                    Price (£) <span class="text-[#c8566b]">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-semibold">£</span>
                                    <input
                                        v-model="form.price"
                                        type="number"
                                        step="0.01"
                                        required
                                        class="w-full pl-8 pr-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
                                    />
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wide mb-1.5">
                                    Compare At (£)
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-semibold">£</span>
                                    <input
                                        v-model="form.compare_price"
                                        type="number"
                                        step="0.01"
                                        class="w-full pl-8 pr-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
                                    />
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wide mb-1.5">
                                    Cost Price (£)
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-semibold">£</span>
                                    <input
                                        v-model="form.cost_price"
                                        type="number"
                                        step="0.01"
                                        class="w-full pl-8 pr-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
                                    />
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-100 dark:border-neutral-800 grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wide mb-1.5">
                                    Stock Quantity
                                </label>
                                <input
                                    v-model="form.stock_quantity"
                                    type="number"
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
                                />
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wide mb-1.5">
                                    Low Stock Alert At
                                </label>
                                <input
                                    v-model="form.min_stock_level"
                                    type="number"
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
                                />
                            </div>

                            <div class="pt-5">
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input
                                        v-model="form.track_stock"
                                        type="checkbox"
                                        class="w-4 h-4 rounded text-[#c8566b] focus:ring-[#c8566b] accent-[#c8566b]"
                                    />
                                    <span class="text-xs font-semibold text-gray-700 dark:text-neutral-300">Track Inventory</span>
                                </label>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Right 1 Col: Status & Categories -->
                <div class="space-y-6">

                    <!-- Visibility -->
                    <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm space-y-4">
                        <div class="flex items-center gap-2 pb-3 border-b border-rose-100/50 dark:border-neutral-800 text-xs font-bold uppercase tracking-wider text-[#c8566b] dark:text-rose-400">
                            <Sparkles class="w-4 h-4" />
                            <span>Visibility & Status</span>
                        </div>

                        <div class="space-y-3">
                            <label class="flex items-start gap-3 p-3 rounded-xl border border-gray-100 dark:border-neutral-800 hover:bg-rose-50/20 dark:hover:bg-neutral-800/30 cursor-pointer transition-colors">
                                <input
                                    v-model="form.is_active"
                                    type="checkbox"
                                    class="w-4 h-4 mt-0.5 rounded text-[#c8566b] focus:ring-[#c8566b] accent-[#c8566b]"
                                />
                                <div>
                                    <p class="text-xs font-bold text-gray-800 dark:text-neutral-200">Active in Store</p>
                                    <p class="text-[11px] text-gray-400 dark:text-neutral-400">Visible to customers</p>
                                </div>
                            </label>

                            <label class="flex items-start gap-3 p-3 rounded-xl border border-gray-100 dark:border-neutral-800 hover:bg-rose-50/20 dark:hover:bg-neutral-800/30 cursor-pointer transition-colors">
                                <input
                                    v-model="form.is_featured"
                                    type="checkbox"
                                    class="w-4 h-4 mt-0.5 rounded text-[#c8566b] focus:ring-[#c8566b] accent-[#c8566b]"
                                />
                                <div>
                                    <p class="text-xs font-bold text-gray-800 dark:text-neutral-200">Featured Toy</p>
                                    <p class="text-[11px] text-gray-400 dark:text-neutral-400">Promoted on homepage</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm space-y-4">
                        <div class="flex items-center gap-2 pb-3 border-b border-rose-100/50 dark:border-neutral-800 text-xs font-bold uppercase tracking-wider text-[#c8566b] dark:text-rose-400">
                            <Layers class="w-4 h-4" />
                            <span>Categories</span>
                        </div>

                        <div class="space-y-1.5 max-h-56 overflow-y-auto pr-1">
                            <label
                                v-for="cat in categories"
                                :key="cat.id"
                                class="flex items-center justify-between p-2.5 rounded-xl border border-gray-100 dark:border-neutral-800 hover:bg-rose-50/30 dark:hover:bg-neutral-800/40 cursor-pointer text-xs"
                            >
                                <span class="font-medium text-gray-700 dark:text-neutral-300">{{ cat.name }}</span>
                                <input
                                    type="checkbox"
                                    :checked="form.category_ids.includes(cat.id)"
                                    @change="toggleCategory(cat.id)"
                                    class="w-4 h-4 rounded text-[#c8566b] focus:ring-[#c8566b] accent-[#c8566b]"
                                />
                            </label>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button
                            @click="submit"
                            :disabled="form.processing"
                            type="button"
                            class="w-full bg-[#c8566b] hover:bg-[#b04860] disabled:bg-gray-400 text-white font-bold py-3.5 rounded-2xl transition-all shadow-md shadow-rose-200 dark:shadow-none active:scale-[0.99] text-xs uppercase tracking-wider flex items-center justify-center gap-2"
                        >
                            <Save class="w-4 h-4" />
                            <span v-if="form.processing">Saving Changes...</span>
                            <span v-else>Update Product 🐾</span>
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </AdminLayout>
</template>
