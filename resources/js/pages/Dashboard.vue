<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Complaint, Stats } from '@/types';
import { route } from 'ziggy-js'

// استيراد مكتبة Excel فقط
import * as XLSX from 'xlsx';

// تعريف الـ Props القادمة من DashboardController
const props = defineProps<{
    complaints: Complaint[];
    stats: Stats;
}>();

// جلب بيانات المستخدم المسجل
const authUser = computed(() => usePage().props.auth.user);

// حالة لعرض التفاصيل في نافذة منبثقة
const selectedComplaint = ref<Complaint | null>(null);

// حالة للقائمة الجانبية على الهواتف المحمولة
const isSidebarOpen = ref(false);

const viewDetails = (complaint: Complaint) => {
    selectedComplaint.value = complaint;
};

const closeModal = () => {
    selectedComplaint.value = null;
};

const toggleSidebar = () => {
    isSidebarOpen.value = !isSidebarOpen.value;
};

// إغلاق الشريط الجانبي عند النقر خارج نطاقه
const closeSidebar = (event: Event) => {
    const sidebar = document.getElementById('sidebar');
    const toggleButton = document.getElementById('sidebar-toggle');
    
    if (sidebar && 
        !sidebar.contains(event.target as Node) && 
        toggleButton && 
        !toggleButton.contains(event.target as Node)) {
        isSidebarOpen.value = false;
    }
};

// إضافة وإزالة مستمع الحدث عند تحميل المكون
onMounted(() => {
    document.addEventListener('click', closeSidebar);
});

onUnmounted(() => {
    document.removeEventListener('click', closeSidebar);
});

// دالة مساعد
const formatDate = (dateString: string) => {
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleDateString('ar-EG', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

// لتلوين حالة الشكوى
const getStatusClass = (status: string) => {
    switch (status) {
        case 'new':
            return 'bg-blue-100 text-blue-800';
        case 'in_progress':
            return 'bg-yellow-100 text-yellow-800';
        case 'resolved':
            return 'bg-green-100 text-green-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
};

// دالة لتحويل حالة الشكوى إلى نص عربي
const getStatusText = (status: string) => {
    switch (status) {
        case 'new':
            return 'جديدة';
        case 'in_progress':
            return 'قيد المراجعة';
        case 'resolved':
            return 'تم الحل';
        default:
            return status;
    }
};

// دالة لتحويل مستوى الأهمية إلى نص عربي
const getUrgencyText = (urgency: string) => {
    switch (urgency) {
        case 'low':
            return 'منخفض';
        case 'medium':
            return 'متوسط';
        case 'high':
            return 'عالي';
        default:
            return urgency;
    }
};

// ========== دالة طباعة الشكوى كـ PDF باستخدام window.print() ==========
const printComplaintPDF = (complaint: Complaint) => {
    // إنشاء نافذة طباعة
    const printWindow = window.open('', '_blank');
    if (!printWindow) {
        alert('يرجى السماح بالنوافذ المنبثقة لاستخدام خاصية الطباعة');
        return;
    }

    // محتوى HTML للطباعة
    const printContent = `
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <meta charset="UTF-8">
            <title>تقرير شكوى إدارية - ${complaint.title}</title>
            <style>
                @media print {
                    @page {
                        size: A4;
                        margin: 1cm;
                    }
                    body {
                        font-family: 'Arial', 'Segoe UI', Tahoma, sans-serif;
                        line-height: 1.4;
                        color: #000;
                        font-size: 12px;
                        margin: 0;
                        padding: 0;
                    }
                    .container {
                        max-width: 100%;
                        padding: 15px;
                    }
                    .header {
                        text-align: center;
                        border-bottom: 2px solid #333;
                        padding-bottom: 10px;
                        margin-bottom: 15px;
                    }
                    .school-logo {
                        height: 60px;
                        margin-bottom: 5px;
                    }
                    .complaint-title {
                        font-size: 16px;
                        font-weight: bold;
                        margin: 5px 0;
                        color: #2c5aa0;
                    }
                    .document-info {
                        font-size: 11px;
                        color: #666;
                    }
                    .section {
                        margin-bottom: 12px;
                        page-break-inside: avoid;
                    }
                    .section-title {
                        background-color: #f0f0f0;
                        padding: 6px 10px;
                        border-right: 3px solid #2c5aa0;
                        font-weight: bold;
                        margin-bottom: 8px;
                        font-size: 13px;
                    }
                    .info-grid {
                        display: grid;
                        grid-template-columns: 1fr 1fr;
                        gap: 8px;
                        margin-bottom: 8px;
                    }
                    .info-item {
                        margin-bottom: 6px;
                    display: flex;
                        flex-direction: column;
                    }
                    .info-label {
                        font-weight: bold;
                        color: #333;
                        margin-bottom: 2px;
                        font-size: 11px;
                    }
                    .info-value {
                        padding: 4px 8px;
                        background-color: #f8f9fa;
                        border-radius: 3px;
                        border-right: 2px solid #2c5aa0;
                        font-size: 11px;
                        min-height: 18px;
                    }
                    .description-box {
                        background-color: #f8f9fa;
                        padding: 8px;
                        border-radius: 3px;
                        border: 1px solid #ddd;
                        margin-top: 5px;
                        white-space: pre-wrap;
                        line-height: 1.4;
                        font-size: 11px;
                        max-height: 200px;
                        overflow: hidden;
                    }
                    .status-badge {
                        display: inline-block;
                        padding: 2px 8px;
                        border-radius: 12px;
                        font-size: 10px;
                        font-weight: bold;
                    }
                    .status-new { background-color: #dbeafe; color: #1e40af; }
                    .status-in_progress { background-color: #fef3c7; color: #92400e; }
                    .status-resolved { background-color: #d1fae5; color: #065f46; }
                    .footer {
                        margin-top: 20px;
                        padding-top: 10px;
                        border-top: 1px solid #ddd;
                        text-align: center;
                        font-size: 10px;
                        color: #666;
                    }
                    .signature-area {
                        margin-top: 20px;
                        display: flex;
                        justify-content: space-between;
                    }
                    .signature-box {
                        text-align: center;
                        border-top: 1px solid #333;
                        padding-top: 5px;
                        width: 150px;
                        font-size: 10px;
                    }
                    .compact-layout .info-grid {
                        grid-template-columns: 1fr;
                        gap: 4px;
                    }
                    .compact-layout .info-item {
                        margin-bottom: 4px;
                    }
                }
                @media screen {
                    body {
                        font-family: 'Arial', 'Segoe UI', Tahoma, sans-serif;
                        line-height: 1.4;
                        color: #000;
                        font-size: 12px;
                        margin: 0;
                        padding: 10px;
                    }
                    .container {
                        max-width: 800px;
                        margin: 0 auto;
                    }
                    .header {
                        text-align: center;
                        border-bottom: 2px solid #333;
                        padding-bottom: 10px;
                        margin-bottom: 15px;
                    }
                    .school-logo {
                        height: 60px;
                        margin-bottom: 5px;
                    }
                    .complaint-title {
                        font-size: 16px;
                        font-weight: bold;
                        margin: 5px 0;
                        color: #2c5aa0;
                    }
                    .document-info {
                        font-size: 11px;
                        color: #666;
                    }
                    .section {
                        margin-bottom: 12px;
                    }
                    .section-title {
                        background-color: #f0f0f0;
                        padding: 6px 10px;
                        border-right: 3px solid #2c5aa0;
                        font-weight: bold;
                        margin-bottom: 8px;
                        font-size: 13px;
                    }
                    .info-grid {
                        display: grid;
                        grid-template-columns: 1fr 1fr;
                        gap: 8px;
                        margin-bottom: 8px;
                    }
                    .info-item {
                        margin-bottom: 6px;
                        display: flex;
                        flex-direction: column;
                    }
                    .info-label {
                        font-weight: bold;
                        color: #333;
                        margin-bottom: 2px;
                        font-size: 11px;
                    }
                    .info-value {
                        padding: 4px 8px;
                        background-color: #f8f9fa;
                        border-radius: 3px;
                        border-right: 2px solid #2c5aa0;
                        font-size: 11px;
                        min-height: 18px;
                    }
                    .description-box {
                        background-color: #f8f9fa;
                        padding: 8px;
                        border-radius: 3px;
                        border: 1px solid #ddd;
                        margin-top: 5px;
                        white-space: pre-wrap;
                        line-height: 1.4;
                        font-size: 11px;
                        max-height: 200px;
                        overflow: auto;
                    }
                    .status-badge {
                        display: inline-block;
                        padding: 2px 8px;
                        border-radius: 12px;
                        font-size: 10px;
                        font-weight: bold;
                    }
                    .status-new { background-color: #dbeafe; color: #1e40af; }
                    .status-in_progress { background-color: #fef3c7; color: #92400e; }
                    .status-resolved { background-color: #d1fae5; color: #065f46; }
                    .footer {
                        margin-top: 20px;
                        padding-top: 10px;
                        border-top: 1px solid #ddd;
                        text-align: center;
                        font-size: 10px;
                        color: #666;
                    }
                    .signature-area {
                        margin-top: 20px;
                        display: flex;
                        justify-content: space-between;
                    }
                    .signature-box {
                        text-align: center;
                        border-top: 1px solid #333;
                        padding-top: 5px;
                        width: 150px;
                        font-size: 10px;
                    }
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <img src="/logo.png" alt="شعار المدرسة" class="school-logo" onerror="this.style.display='none'">
                    <div class="complaint-title">تقرير شكوى إدارية</div>
                    <div class="document-info">
                        نظام إدارة الشكاوى - المدرسة الثانوية
                    </div>
                </div>

                <div class="section">
                    <div class="section-title">معلومات الشكوى</div>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">رقم الشكوى</div>
                            <div class="info-value">${complaint.id}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">تاريخ الإرسال</div>
                            <div class="info-value">${formatDate(complaint.created_at)}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">العنوان</div>
                            <div class="info-value">${complaint.title}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">النوع</div>
                            <div class="info-value">${complaint.complaint_type}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">الأهمية</div>
                            <div class="info-value">${getUrgencyText(complaint.urgency_level)}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">الحالة</div>
                            <div class="info-value">
                                <span class="status-badge status-${complaint.status}">
                                    ${getStatusText(complaint.status)}
                                </span>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">تاريخ الواقعة</div>
                            <div class="info-value">${complaint.incident_date ? formatDate(complaint.incident_date) : 'غير محدد'}</div>
                        </div>
                    </div>
                </div>

                <div class="section">
                    <div class="section-title">تفاصيل الشكوى</div>
                    <div class="info-item">
                        <div class="info-label">الأطراف المعنية</div>
                        <div class="info-value">${complaint.involved_parties || 'لم يذكر'}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">الوصف</div>
                        <div class="description-box">${complaint.description}</div>
                    </div>
                </div>

                <div class="section">
                    <div class="section-title">معلومات المرسل</div>
                    <div class="info-grid compact-layout">
                        <div class="info-item">
                            <div class="info-label">${complaint.submitter_name ? 'اسم المرسل' : 'نوع الإبلاغ'}</div>
                            <div class="info-value">${complaint.submitter_name || 'مجهول'}</div>
                        </div>
                    </div>
                </div>

                <div class="footer">
                    <div class="document-info">
                        تم الإنشاء: ${new Date().toLocaleDateString('ar-EG')}
                    </div>
                    
                    <div class="signature-area">
                        <div class="signature-box">
                            توقيع المدير<br>
                            .................
                        </div>
                        <div class="signature-box">
                            ختم المدرسة<br>
                            [ &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; ]
                        </div>
                    </div>
                    
                    <div style="margin-top: 15px; font-size: 9px; color: #999;">
                        Caledonian IT Department - وثيقة رسمية - جميع الحقوق محفوظة
                    </div>
                </div>
            </div>
        </body>
        </html>
    `;

    // كتابة المحتوى في النافذة
    printWindow.document.write(printContent);
    printWindow.document.close();

    // الانتظار قليلاً لتحميل المحتوى ثم فتح نافذة الطباعة
    setTimeout(() => {
        printWindow.print();
    }, 500);
};

// ========== دالة تصدير جميع الشكاوى كـ Excel ==========
const exportAllComplaintsToExcel = () => {
    if (props.complaints.length === 0) {
        alert('لا توجد شكاوى لتصديرها');
        return;
    }
    
    // تحضير البيانات للتصدير
    const excelData = props.complaints.map(complaint => ({
        'رقم الشكوى': complaint.id,
        'العنوان': complaint.title,
        'نوع الشكوى': complaint.complaint_type,
        'مستوى الأهمية': getUrgencyText(complaint.urgency_level),
        'الحالة': getStatusText(complaint.status),
        'تاريخ الإرسال': formatDate(complaint.created_at),
        'تاريخ الواقعة': complaint.incident_date ? formatDate(complaint.incident_date) : 'غير محدد',
        'الأطراف المعنية': complaint.involved_parties || 'غير محدد',
        'اسم المرسل': complaint.submitter_name || 'مجهول',
        'وصف الشكوى': complaint.description
    }));
    
    // إنشاء workbook جديد
    const wb = XLSX.utils.book_new();
    const ws = XLSX.utils.json_to_sheet(excelData);
    
    // إضافة الورقة إلى workbook
    XLSX.utils.book_append_sheet(wb, ws, 'الشكاوى');
    
    // تصدير الملف
    XLSX.writeFile(wb, `جميع_الشكاوى_${new Date().toLocaleDateString('ar-EG').replace(/\//g, '-')}.xlsx`);
};
</script>

<template>
    <Head title="لوحة التحكم" />

    <div class="flex h-screen bg-gray-100 font-tajawal" dir="rtl">
        <!-- زر فتح/إغلاق الشريط الجانبي للهواتف المحمولة -->
        <button
            id="sidebar-toggle"
            @click="toggleSidebar"
            class="md:hidden fixed top-4 right-4 z-50 p-2 bg-gray-800 text-white rounded-lg shadow-lg"
        >
            <i class="fas fa-bars"></i>
        </button>

        <!-- الشريط الجانبي -->
        <aside 
            id="sidebar"
            :class="[
                'w-64 bg-gray-900 text-white flex flex-col fixed md:relative inset-y-0 right-0 transform transition-transform duration-300 ease-in-out z-40',
                isSidebarOpen ? 'translate-x-0' : 'translate-x-full md:translate-x-0'
            ]"
        >
            <div class="flex items-center justify-center h-20 border-b border-gray-700">
                <img src="/logo.png" alt="Logo" class="h-10 w-auto invert brightness-0"/>
                <span class="ml-2 text-xl font-bold">لوحة التحكم</span>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2">
                <Link
                    :href="route('dashboard')"
                    class="flex items-center px-4 py-2 rounded-lg bg-indigo-600 text-white"
                >
                    <i class="fas fa-tachometer-alt ml-3"></i>
                    <span>نظرة عامة</span>
                </Link>
            </nav>
            <div class="border-t border-gray-700 p-4">
                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="flex items-center w-full px-4 py-2 rounded-lg text-gray-300 hover:bg-red-600"
                >
                    <i class="fas fa-sign-out-alt ml-3"></i>
                    <span>تسجيل الخروج</span>
                </Link>
            </div>
        </aside>

        <!-- المحتوى الرئيسي -->
        <div class="flex-1 flex flex-col overflow-hidden md:ml-0">
            <!-- الهيدر العلوي -->
            <header class="bg-white shadow-sm z-10">
                <div class="container mx-auto px-4 sm:px-6 py-4 flex justify-between items-center">
                    <h1 class="text-lg sm:text-xl md:text-2xl font-semibold text-gray-800">
                        مرحباً، {{ authUser?.name }}
                    </h1>
                    <div class="text-xs sm:text-sm text-gray-500 text-left">
                        {{ new Date().toLocaleDateString('ar-EG', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}
                    </div>
                </div>
            </header>

            <!-- محتوى الصفحة -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-4 sm:p-6">
                <!-- بطاقات الإحصائيات -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                    <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 flex items-center space-x-4 space-x-reverse">
                        <div class="p-2 sm:p-3 rounded-full bg-blue-100 text-blue-600">
                            <i class="fas fa-envelope-open-text text-lg sm:text-xl md:fa-2x"></i>
                        </div>
                        <div>
                            <p class="text-xs sm:text-sm font-medium text-gray-500">الشكاوى الجديدة</p>
                            <p class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-900">{{ stats.new }}</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 flex items-center space-x-4 space-x-reverse">
                        <div class="p-2 sm:p-3 rounded-full bg-yellow-100 text-yellow-600">
                            <i class="fas fa-spinner text-lg sm:text-xl md:fa-2x"></i>
                        </div>
                        <div>
                            <p class="text-xs sm:text-sm font-medium text-gray-500">قيد المراجعة</p>
                            <p class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-900">{{ stats.in_progress }}</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 flex items-center space-x-4 space-x-reverse">
                        <div class="p-2 sm:p-3 rounded-full bg-green-100 text-green-600">
                            <i class="fas fa-check-circle text-lg sm:text-xl md:fa-2x"></i>
                        </div>
                        <div>
                            <p class="text-xs sm:text-sm font-medium text-gray-500">الشكاوى الشهرية</p>
                            <p class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-900">{{ stats.monthly }}</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 flex items-center space-x-4 space-x-reverse">
                        <div class="p-2 sm:p-3 rounded-full bg-gray-100 text-gray-600">
                            <i class="fas fa-folder-open text-lg sm:text-xl md:fa-2x"></i>
                        </div>
                        <div>
                            <p class="text-xs sm:text-sm font-medium text-gray-500">إجمالي الشكاوى</p>
                            <p class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-900">{{ stats.total }}</p>
                        </div>
                    </div>
                </div>

                <!-- أزرار التصدير -->
                <div class="mt-6 flex flex-wrap gap-3 justify-end">
                    <button 
                        @click="exportAllComplaintsToExcel" 
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors"
                    >
                        <i class="fas fa-file-excel ml-2"></i>
                        تصدير جميع الشكاوى (Excel)
                    </button>
                </div>

                <!-- جدول الشكاوى -->
                <div class="mt-4 bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="p-4 sm:p-6 border-b">
                        <h2 class="text-lg sm:text-xl font-semibold text-gray-800">أحدث الشكاوى</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-max">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 sm:px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">العنوان</th>
                                    <th class="px-3 sm:px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">النوع</th>
                                    <th class="px-3 sm:px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الحالة</th>
                                    <th class="px-3 sm:px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">تاريخ الإرسال</th>
                                    <th class="px-3 sm:px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">إجراءات</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr v-if="complaints.length === 0">
                                    <td colspan="5" class="px-3 sm:px-6 py-8 sm:py-12 text-center text-gray-500 text-sm">
                                        لا توجد أي شكاوى لعرضها حتى الآن.
                                    </td>
                                </tr>
                                <tr v-for="complaint in complaints" :key="complaint.id" class="hover:bg-gray-50">
                                    <td class="px-3 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-xs sm:text-sm font-medium text-gray-900 max-w-[120px] truncate">{{ complaint.title }}</td>
                                    <td class="px-3 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-xs sm:text-sm text-gray-700">{{ complaint.complaint_type }}</td>
                                    <td class="px-3 sm:px-6 py-3 sm:py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 inline-flex text-xs leading-4 font-semibold rounded-full" :class="getStatusClass(complaint.status)">
                                            {{ getStatusText(complaint.status) }}
                                        </span>
                                    </td>
                                    <td class="px-3 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-xs sm:text-sm text-gray-700">{{ formatDate(complaint.created_at) }}</td>
                                    <td class="px-3 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-xs sm:text-sm font-medium space-x-2 space-x-reverse">
                                        <button @click="viewDetails(complaint)" class="text-indigo-600 hover:text-indigo-900 text-xs sm:text-sm">
                                            عرض التفاصيل
                                        </button>
                                        <button 
                                            @click="printComplaintPDF(complaint)" 
                                            class="text-red-600 hover:text-red-900 text-xs sm:text-sm"
                                        >
                                            طباعة PDF
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- نافذة عرض التفاصيل (Modal) بتصميم Glassy -->
    <div v-if="selectedComplaint" class="fixed inset-0 z-50 flex items-center justify-center p-2 sm:p-4" @click.self="closeModal">
        <!-- Overlay Glassy مع تأثير Blur -->
        <div class="absolute inset-0 bg-white/20 backdrop-blur-md backdrop-saturate-150"></div>
        
        <!-- النافذة المنبثقة -->
        <div class="relative bg-white/80 backdrop-blur-xl backdrop-saturate-150 border border-white/30 rounded-2xl shadow-2xl max-w-2xl w-full m-2 sm:m-4 overflow-hidden transform transition-all duration-300 max-h-[90vh] overflow-y-auto" dir="rtl">
            <!-- الهيدر مع تأثير زجاجي -->
            <div class="flex justify-between items-center p-4 sm:p-5 border-b border-white/30 bg-white/40 backdrop-blur-sm">
                <h3 class="text-lg sm:text-xl font-semibold text-gray-800 truncate">{{ selectedComplaint.title }}</h3>
                <button @click="closeModal" class="text-gray-500 hover:text-gray-700 transition-colors duration-200 p-1 rounded-full hover:bg-white/50">
                    <i class="fas fa-times text-lg sm:fa-lg"></i>
                </button>
            </div>
            
            <!-- محتوى النافذة -->
            <div class="p-4 sm:p-6 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 text-sm">
                    <div class="bg-white/50 p-3 rounded-lg backdrop-blur-sm">
                        <strong class="text-gray-700">النوع:</strong>
                        <p class="text-gray-800 mt-1">{{ selectedComplaint.complaint_type }}</p>
                    </div>
                    <div class="bg-white/50 p-3 rounded-lg backdrop-blur-sm">
                        <strong class="text-gray-700">الحالة:</strong>
                        <p class="text-gray-800 mt-1">
                            <span class="px-2 py-1 inline-flex text-xs leading-4 font-semibold rounded-full" :class="getStatusClass(selectedComplaint.status)">
                                {{ getStatusText(selectedComplaint.status) }}
                            </span>
                        </p>
                    </div>
                    <div class="bg-white/50 p-3 rounded-lg backdrop-blur-sm">
                        <strong class="text-gray-700">مستوى الأهمية:</strong>
                        <p class="text-gray-800 mt-1">{{ getUrgencyText(selectedComplaint.urgency_level) }}</p>
                    </div>
                    <div class="bg-white/50 p-3 rounded-lg backdrop-blur-sm">
                        <strong class="text-gray-700">تاريخ الإرسال:</strong>
                        <p class="text-gray-800 mt-1">{{ formatDate(selectedComplaint.created_at) }}</p>
                    </div>
                    <div class="bg-white/50 p-3 rounded-lg backdrop-blur-sm">
                        <strong class="text-gray-700">تاريخ الواقعة:</strong>
                        <p class="text-gray-800 mt-1">{{ formatDate(selectedComplaint.incident_date) }}</p>
                    </div>
                </div>
                
                <div class="bg-white/50 p-3 rounded-lg backdrop-blur-sm text-sm">
                    <strong class="text-gray-700">الأطراف المعنية:</strong>
                    <p class="text-gray-800 mt-1">{{ selectedComplaint.involved_parties || 'لم يذكر' }}</p>
                </div>
                
                <div class="bg-white/50 p-3 rounded-lg backdrop-blur-sm text-sm">
                    <strong class="text-gray-700">تفاصيل الشكوى:</strong>
                    <p class="text-gray-800 bg-white/30 p-3 rounded-lg whitespace-pre-wrap mt-1 backdrop-blur-sm">{{ selectedComplaint.description }}</p>
                </div>
                
                <hr class="my-3 sm:my-4 border-white/30"/>
                
                <div class="bg-white/50 p-3 rounded-lg backdrop-blur-sm text-sm" v-if="selectedComplaint.submitter_name">
                    <h4 class="font-semibold mb-2 text-gray-700">معلومات المرسل (صاحب البلاغ)</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <div>
                            <strong class="text-gray-700">الاسم:</strong>
                            <p class="text-gray-800 mt-1">{{ selectedComplaint.submitter_name }}</p>
                        </div>
                    </div>
                </div>
                 <div class="bg-white/50 p-3 rounded-lg backdrop-blur-sm text-sm" v-else>
                    <h4 class="font-semibold mb-2 text-gray-700">معلومات المرسل</h4>
                    <p class="text-gray-600">اختار المرسل عدم الكشف عن هويته.</p>
                </div>
            </div>
            
            <!-- زر الإغلاق وطباعة PDF -->
            <div class="p-3 sm:p-4 bg-white/40 backdrop-blur-sm border-t border-white/30 text-left flex justify-between items-center">
                <button 
                    @click="printComplaintPDF(selectedComplaint)" 
                    class="px-4 sm:px-6 py-2 bg-red-600/80 hover:bg-red-700/80 text-white rounded-lg transition-all duration-200 text-sm sm:text-base backdrop-blur-sm border border-white/20 flex items-center"
                >
                    <i class="fas fa-print ml-2"></i>
                    طباعة التقرير
                </button>
                <button @click="closeModal" class="px-4 sm:px-6 py-2 bg-gray-600/80 hover:bg-gray-700/80 text-white rounded-lg transition-all duration-200 text-sm sm:text-base backdrop-blur-sm border border-white/20">
                    إغلاق
                </button>
            </div>
        </div>
    </div>
</template>