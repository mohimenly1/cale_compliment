<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref, computed, onMounted } from 'vue';

// رسالة النجاح التي ستأتي من Laravel
defineProps({
    success: String,
});

// حالة اللغة - الافتراضي العربية
const currentLanguage = ref('ar');

// دالة لتعيين اتجاه الصفحة
const setPageDirection = (lang) => {
    document.documentElement.dir = lang === 'ar' ? 'rtl' : 'ltr';
    document.documentElement.lang = lang;
};

// تعيين الاتجاه عند التحميل الأولي
onMounted(() => {
    setPageDirection(currentLanguage.value);
});

// الترجمات
const translations = computed(() => {
    return currentLanguage.value === 'ar' ? {
        title: 'نظام الشكاوى والمقترحات',
        subtitle: 'مساحتك الآمنة لمشاركة ملاحظاتك بسرية تامة لبيئة عمل أفضل في مدرسة كاليدونيا الدولية.',
        complaintType: 'نوع البلاغ',
        selectComplaintType: '-- اختر نوع البلاغ --',
        urgencyLevel: 'مستوى الأهمية',
        complaintTitle: 'عنوان الشكوى / المقترح',
        titlePlaceholder: 'مثال: تأخر في صيانة أجهزة العرض',
        details: 'التفاصيل الكاملة',
        detailsPlaceholder: 'يرجى كتابة جميع التفاصيل بوضوح...',
        incidentDate: 'تاريخ الواقعة (إن وجد)',
        involvedParties: 'الأطراف المعنية (إن وجد)',
        involvedPartiesPlaceholder: 'مثل : قسم شؤون الطلبة',
        revealIdentity: 'أرغب في الكشف عن هويتي (اختياري)',
        revealIdentityNote: 'لن يتم تسجيل هويتك ما لم تختر هذا الخيار وتملأ الحقول أدناه.',
        fullName: 'الاسم الكامل',
        email: 'البريد الإلكتروني',
        submit: 'إرسال البلاغ',
        submitting: 'جاري الإرسال...',
        successTitle: 'تم الإرسال بنجاح'
    } : {
        title: 'Complaints and Suggestions System',
        subtitle: 'Your safe space to share feedback confidentially for a better work environment at Caledonian International School.',
        complaintType: 'Complaint Type',
        selectComplaintType: '-- Select Complaint Type --',
        urgencyLevel: 'Urgency Level',
        complaintTitle: 'Complaint / Suggestion Title',
        titlePlaceholder: 'Example: Delay in maintenance of projectors',
        details: 'Full Details',
        detailsPlaceholder: 'Please write all details clearly...',
        incidentDate: 'Incident Date (if any)',
        involvedParties: 'Involved Parties (if any)',
        involvedPartiesPlaceholder: 'Example: Secondary School Department',
        revealIdentity: 'I wish to reveal my identity (optional)',
        revealIdentityNote: 'Your identity will not be recorded unless you choose this option and fill in the fields below.',
        fullName: 'Full Name',
        email: 'Email Address',
        submit: 'Submit Report',
        submitting: 'Submitting...',
        successTitle: 'Submitted Successfully'
    };
});

// أنواع الشكاوى حسب اللغة
const complaintTypes = computed(() => {
    return currentLanguage.value === 'ar' ? [
        'أكاديمي',
        'إداري',
        'سلوكي / بين الأشخاص',
        'مرافق وصيانة',
        'مالي',
        'مقترح تطويري',
        'آخر'
    ] : [
        'Academic',
        'Administrative',
        'Behavioral / Interpersonal',
        'Facilities and Maintenance',
        'Financial',
        'Development Proposal',
        'Other'
    ];
});

// مستويات الأهمية حسب اللغة
const urgencyLevels = computed(() => {
    return currentLanguage.value === 'ar' ? {
        normal: 'عادي',
        medium: 'متوسط الأهمية',
        high: 'عاجل'
    } : {
        normal: 'Normal',
        medium: 'Medium Priority',
        high: 'Urgent'
    };
});

// تبديل اللغة
const switchLanguage = (lang) => {
    currentLanguage.value = lang;
    setPageDirection(lang);
};

// إدارة حالة النموذج باستخدام useForm من Inertia
const form = useForm({
    complaint_type: '',
    urgency_level: 'normal',
    incident_date: null,
    title: '',
    description: '',
    involved_parties: '',
    reveal_identity: false,
    submitter_name: '',
    submitter_email: '',
});

const submit = () => {
    form.post(route('complaints.store'), {
        onSuccess: () => {
            form.reset();
        },
    });
};
</script>
<template>
    <Head :title="translations.title" />
    
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center p-4" :class="currentLanguage === 'en' ? 'font-sans' : 'font-tajawal'">
        <div class="w-full max-w-4xl">
            <!-- مبدل اللغة -->
            <div class="flex justify-end mb-6">
                <div class="bg-white rounded-lg shadow-sm p-1 flex">
                    <button 
                        @click="switchLanguage('ar')" 
                        class="px-4 py-2 rounded-md transition-all duration-200"
                        :class="currentLanguage === 'ar' ? 'bg-indigo-500 text-white shadow-md' : 'text-gray-600 hover:text-indigo-600'"
                    >
                        العربية
                    </button>
                    <button 
                        @click="switchLanguage('en')" 
                        class="px-4 py-2 rounded-md transition-all duration-200"
                        :class="currentLanguage === 'en' ? 'bg-indigo-500 text-white shadow-md' : 'text-gray-600 hover:text-indigo-600'"
                    >
                        English
                    </button>
                </div>
            </div>

            <!-- البطاقة الرئيسية -->
            <div class="bg-white shadow-2xl rounded-2xl overflow-hidden transition-all duration-300 hover:shadow-3xl">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-1"></div>
                
                <div class="p-8 space-y-8">
                    <!-- العنوان والوصف -->
                    <div class="text-center">
    <div class="flex justify-center mb-4">
        <img 
            src="/logo.png" 
            alt="Caledonian School Logo" 
            class="h-20 w-auto object-contain"
        />
    </div>
    <h1 class="text-3xl font-bold text-gray-800 mb-3">{{ translations.title }}</h1>
    <p class="text-gray-600 text-lg leading-relaxed max-w-2xl mx-auto">
        {{ translations.subtitle }}
    </p>
</div>

                    <!-- رسالة النجاح -->
                    <div v-if="$page.props.flash.success" class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 flex items-start" :class="currentLanguage === 'ar' ? 'flex-row-reverse space-x-reverse space-x-3' : 'space-x-3'">
                        <i class="fas fa-check-circle text-emerald-500 text-xl mt-0.5"></i>
                        <div>
                            <p class="font-bold text-emerald-800">{{ translations.successTitle }}</p>
                            <p class="text-emerald-700">{{ $page.props.flash.success }}</p>
                        </div>
                    </div>

                    <!-- النموذج -->
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- نوع البلاغ ومستوى الأهمية -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- نوع البلاغ -->
                            <div>
                                <label for="complaint_type" class="block text-sm font-medium text-gray-700 mb-2">{{ translations.complaintType }}</label>
                                <div class="relative">
                                    <select 
                                        id="complaint_type" 
                                        v-model="form.complaint_type" 
                                        required 
                                        class="text-gray-900 w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white appearance-none pr-10 text-gray-900"
                                    >
                                        <option disabled value="">{{ translations.selectComplaintType }}</option>
                                        <option v-for="type in complaintTypes" :key="type" :value="type">
                                            {{ type }}
                                        </option>
                                    </select>
                                    <div class="absolute inset-y-0 flex items-center pointer-events-none text-gray-400" :class="currentLanguage === 'ar' ? 'left-3' : 'right-3'">
                                        <i class="fas fa-chevron-down"></i>
                                    </div>
                                </div>
                                <div v-if="form.errors.complaint_type" class="text-sm text-red-600 mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ form.errors.complaint_type }}
                                </div>
                            </div>

                            <!-- مستوى الأهمية -->
                            <div>
                                <label for="urgency_level" class="block text-sm font-medium text-gray-700 mb-2">{{ translations.urgencyLevel }}</label>
                                <div class="relative">
                                    <select 
                                        id="urgency_level" 
                                        v-model="form.urgency_level" 
                                        class="text-gray-900 w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white appearance-none pr-10"
                                    >
                                        <option 
                                            v-for="(label, value) in urgencyLevels" 
                                            :key="value" 
                                            :value="value"
                                            :class="{
                                                'text-green-600': value === 'normal',
                                                'text-yellow-600': value === 'medium', 
                                                'text-red-600': value === 'high'
                                            }"
                                        >
                                            {{ label }}
                                        </option>
                                    </select>
                                    <div class="absolute inset-y-0 flex items-center pointer-events-none text-gray-400" :class="currentLanguage === 'ar' ? 'left-3' : 'right-3'">
                                        <i class="fas fa-chevron-down"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- عنوان الشكوى -->
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">{{ translations.complaintTitle }}</label>
                            <input 
                                type="text" 
                                id="title" 
                                v-model="form.title" 
                                required 
                                class="text-gray-900 w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white"
                                :placeholder="translations.titlePlaceholder"
                            >
                            <div v-if="form.errors.title" class="text-sm text-red-600 mt-1 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ form.errors.title }}
                            </div>
                        </div>

                        <!-- التفاصيل -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">{{ translations.details }}</label>
                            <textarea 
                                id="description" 
                                v-model="form.description" 
                                rows="5" 
                                required 
                                class="text-gray-900 w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white resize-vertical min-h-[120px]"
                                :placeholder="translations.detailsPlaceholder"
                            ></textarea>
                            <div v-if="form.errors.description" class="text-sm text-red-600 mt-1 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ form.errors.description }}
                            </div>
                        </div>

                        <!-- التاريخ والأطراف -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- تاريخ الواقعة -->
                            <div>
                                <label for="incident_date" class="block text-sm font-medium text-gray-700 mb-2">{{ translations.incidentDate }}</label>
                                <div class="relative">
                                    <input 
                                        type="date" 
                                        id="incident_date" 
                                        v-model="form.incident_date" 
                                        class="text-gray-900 w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white pr-10"
                                    >
                                    <i class="fas fa-calendar absolute top-1/2 transform -translate-y-1/2 text-gray-400" :class="currentLanguage === 'ar' ? 'left-3' : 'right-3'"></i>
                                </div>
                            </div>

                            <!-- الأطراف المعنية -->
                            <div>
                                <label for="involved_parties" class="block text-sm font-medium text-gray-700 mb-2">{{ translations.involvedParties }}</label>
                                <input 
                                    type="text" 
                                    id="involved_parties" 
                                    v-model="form.involved_parties" 
                                    class="text-gray-900 w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white"
                                    :placeholder="translations.involvedPartiesPlaceholder"
                                >
                            </div>
                        </div>

                        <!-- الكشف عن الهوية -->
                        <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 transition-all duration-300 hover:bg-gray-100">
                            <div class="flex items-start" :class="currentLanguage === 'ar' ? 'flex-row-reverse space-x-reverse space-x-3' : 'space-x-3'">
                                <div class="flex items-center h-5 mt-1">
                                    <input 
                                        id="reveal_identity" 
                                        type="checkbox" 
                                        v-model="form.reveal_identity" 
                                        class="h-5 w-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"
                                    >
                                </div>
                                <div class="flex-1">
                                    <label for="reveal_identity" class="block text-sm font-medium text-gray-700 cursor-pointer mb-1">{{ translations.revealIdentity }}</label>
                                    <p class="text-gray-500 text-sm">{{ translations.revealIdentityNote }}</p>
                                </div>
                            </div>
                            
                            <!-- معلومات الهوية -->
                            <div v-if="form.reveal_identity" class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="submitter_name" class="block text-sm font-medium text-gray-700 mb-2">{{ translations.fullName }}</label>
                                    <input 
                                        type="text" 
                                        id="submitter_name" 
                                        v-model="form.submitter_name" 
                                        class="text-gray-900 w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white"
                                        :required="form.reveal_identity"
                                    >
                                    <div v-if="form.errors.submitter_name" class="text-sm text-red-600 mt-1 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ form.errors.submitter_name }}
                                    </div>
                                </div>
                            
                            </div>
                        </div>

                        <!-- زر الإرسال -->
                        <div class="pt-4">
                            <button 
                                type="submit" 
                                :disabled="form.processing" 
                                class="w-full flex justify-center items-center py-4 px-6 border border-transparent rounded-xl shadow-lg text-base font-medium text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 transform hover:-translate-y-0.5"
                            >
                                <i class="fas fa-paper-plane" :class="currentLanguage === 'ar' ? 'mr-0 ml-2' : 'mr-2'"></i>
                                <span v-if="form.processing">{{ translations.submitting }}</span>
                                <span v-else>{{ translations.submit }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<style>
@import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap');

.font-tajawal {
    font-family: 'Tajawal', sans-serif;
}

.shadow-3xl {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}
</style>