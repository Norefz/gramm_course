import { Head, router, useForm } from '@inertiajs/react';
import { useEffect, useMemo, useState } from 'react';

interface CourseRecord {
    id: number;
    title: string;
    description: string;
    thumbnail: string;
    rating: number;
    price: number;
    tags: string | null;
    teacher: string | null;
    what_you_learn?: string | null;
    lesson_titles?: string | null;
    teacher_id?: number | null;
}
interface Props {
    laravelVersion: string;
    courses?: CourseRecord[];
}
type Course = {
    id?: number;
    title: string;
    description: string;
    long_description?: string | null;
    what_you_learn?: string | null;
    lesson_titles?: string[];
    teacher: string;
    teacher_photo?: string | null;
    category: string;
    price: number;
    rating: string | number;
    image: string;
    tags: string[];
    can_manage?: boolean;
};
type Lesson = { id: number; title: string; description: string; material: string; video_url?: string | null };
type TeacherCourseSummary = {
    id: number;
    title: string;
    description?: string;
    thumbnail?: string | null;
    tags?: string | null;
    rating?: number;
    price?: number;
    students?: number;
    lessons?: number;
};
type TeacherStudent = { student: string; course: string; purchase_date: string };
type StudentCourseSummary = { id: number; title: string; thumbnail: string; lessons: number };
type AdminEnrollment = { student: string; course: string; teacher: string | null; purchase_date: string };
type AdminActivity = {
    name: string | null;
    course: string;
    activity_time: string;
    activity_type: 'student' | 'teacher' | 'error';
    request_id?: string | null;
};
type UserSummary = { id: number; username: string; role: 'student' | 'teacher' | 'admin'; photo?: string | null };
const teacherPages = ['dashboard', 'teacher-courses', 'teacher-materials', 'teacher-students'] as const;
const adminPages = ['dashboard', 'admin-courses', 'admin-enrollments', 'admin-activity'] as const;

const courseTags = ['html', 'css', 'js', 'php', 'react', 'vue', 'design', 'sql', 'data', 'figma'];
const parseTags = (value: string | null | undefined): string[] => {
    try {
        const parsed: unknown = value ? JSON.parse(value) : [];
        return Array.isArray(parsed) ? parsed.filter((item): item is string => typeof item === 'string') : [];
    } catch {
        return [];
    }
};
const money = (price: number) => `Rp ${new Intl.NumberFormat('id-ID').format(price)}`;
const teacherDisplayName = (name: string) =>
    name === 'demo_teacher_other' ? 'Pengajar demo 2' : name.startsWith('demo_') ? 'Pengajar demo' : name;
const defaultProfileImage = '/default-pfp.jpg';
const teacherNavigation = [
    { page: 'dashboard', label: 'Home', title: 'Home' },
    { page: 'teacher-courses', label: 'Kursus', title: 'Kursus kamu' },
    { page: 'teacher-materials', label: 'Materi', title: 'Materi kelas' },
    { page: 'teacher-students', label: 'Student', title: 'Student terdaftar' },
];
const adminNavigation = [
    { page: 'dashboard', label: 'Home', title: 'Home' },
    { page: 'admin-courses', label: 'Kursus', title: 'Semua kursus' },
    { page: 'admin-enrollments', label: 'Pendaftaran', title: 'Pendaftaran student' },
    { page: 'admin-activity', label: 'Aktivitas', title: 'Aktivitas terbaru' },
];
const studentNavigation = [
    { page: 'dashboard', label: 'Home' },
    { page: 'student-courses', label: 'Kursus saya' },
];
const profileImageUrl = (photo?: string | null) => {
    if (!photo || photo.toLowerCase().includes('default_pfp.jpg')) return defaultProfileImage;
    if (/^https?:\/\//i.test(photo) || photo.startsWith('/')) return photo;
    return `/${photo.replace(/^\.\//, '')}`;
};
const learningPoints = (value?: string | null) =>
    value
        ?.split(/\r?\n/)
        .map((item) => item.trim())
        .filter(Boolean) ?? [];
const dashboardCountLabels: Record<string, string> = {
    users: 'Pengguna',
    students: 'Student',
    teachers: 'Teacher',
    courses: 'Kursus',
    enrollments: 'Enrollment',
};
const formatDate = (value: string) => {
    const date = new Date(value.includes('T') ? value : value.replace(' ', 'T'));
    return Number.isNaN(date.getTime())
        ? value
        : date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
};
const imageUrl = (image: string, width = 700) =>
    image.startsWith('http') ? image : `https://images.unsplash.com/${image}?auto=format&fit=crop&w=${width}&q=85`;

function TechIcon({ name }: { name: string }) {
    const common = {
        width: 19,
        height: 19,
        viewBox: '0 0 24 24',
        fill: 'none',
        stroke: 'currentColor',
        strokeWidth: 1.8,
        strokeLinecap: 'round' as const,
        strokeLinejoin: 'round' as const,
        'aria-hidden': true as const,
    };
    if (name === 'html' || name === 'css')
        return (
            <svg {...common}>
                <path d="m5 3 1.3 16L12 21l5.7-2L19 3H5Z" />
                <path d="M8 7h8l-.4 3H9l.3 3h6l-.4 3-2.9 1-2.8-1-.2-1.5" />
            </svg>
        );
    if (name === 'js')
        return (
            <svg {...common} stroke="none">
                <rect x="3" y="3" width="18" height="18" rx="2" fill="#f7df1e" />
                <text x="5" y="16.5" fill="#172235" fontSize="9" fontWeight="900">
                    JS
                </text>
            </svg>
        );
    if (name === 'php')
        return (
            <svg {...common}>
                <ellipse cx="12" cy="12" rx="10" ry="6" />
                <text x="4.5" y="14" fill="currentColor" stroke="none" fontSize="6.5" fontWeight="900">
                    PHP
                </text>
            </svg>
        );
    if (name === 'react')
        return (
            <svg {...common}>
                <ellipse cx="12" cy="12" rx="10" ry="4" />
                <ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(60 12 12)" />
                <ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(120 12 12)" />
                <circle cx="12" cy="12" r="1.5" fill="currentColor" />
            </svg>
        );
    if (name === 'vue')
        return (
            <svg {...common}>
                <path d="m3 5 9 15 9-15h-5l-4 7-4-7H3Z" />
                <path d="m8 5 4 7 4-7" />
            </svg>
        );
    if (name === 'sql')
        return (
            <svg {...common}>
                <ellipse cx="12" cy="5" rx="8" ry="3" />
                <path d="M4 5v7c0 1.7 3.6 3 8 3s8-1.3 8-3V5M4 12v7c0 1.7 3.6 3 8 3s8-1.3 8-3v-7" />
            </svg>
        );
    if (name === 'data')
        return (
            <svg {...common}>
                <path d="M4 20h16" />
                <rect x="5" y="11" width="3" height="7" rx=".5" fill="currentColor" stroke="none" />
                <rect x="10.5" y="7" width="3" height="11" rx=".5" fill="currentColor" stroke="none" />
                <rect x="16" y="4" width="3" height="14" rx=".5" fill="currentColor" stroke="none" />
            </svg>
        );
    if (name === 'figma')
        return (
            <svg {...common} fill="currentColor" stroke="none">
                <path d="M8 2h4v6H8a3 3 0 1 1 0-6Zm4 0h4a3 3 0 1 1 0 6h-4V2Zm-4 6h4v6H8a3 3 0 1 1 0-6Zm4 0h4a3 3 0 1 1 0 6h-4V8Zm-4 6h4v4a3 3 0 1 1-4-2.83V14Z" />
            </svg>
        );
    if (name === 'design')
        return (
            <svg {...common}>
                <path d="m14 4 6 6-9.5 9.5L4 21l1.5-6.5L14 4Z" />
                <path d="m12 6 6 6M5.5 14.5l4 4" />
            </svg>
        );
    return (
        <svg {...common}>
            <path d="m12 3 2.6 5.4L20 11l-5.4 2.6L12 19l-2.6-5.4L4 11l5.4-2.6L12 3Z" />
            <path d="m19 15 .9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15Z" />
        </svg>
    );
}

function TeacherNavIcon({ page }: { page: string }) {
    const common = {
        width: 18,
        height: 18,
        viewBox: '0 0 24 24',
        fill: 'none',
        stroke: 'currentColor',
        strokeWidth: 1.8,
        strokeLinecap: 'round' as const,
        strokeLinejoin: 'round' as const,
        'aria-hidden': true as const,
    };
    if (page === 'dashboard')
        return (
            <svg {...common}>
                <path d="M3 12h8V4H3v8Zm10 8h8v-8h-8v8ZM3 20h8v-6H3v6Zm10-10h8V4h-8v6Z" />
            </svg>
        );
    if (page === 'student-courses')
        return (
            <svg {...common}>
                <path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H20v17H7.5A2.5 2.5 0 0 0 5 21.5v-17Z" />
                <path d="M5 5h12M9 9h7M9 13h5" />
            </svg>
        );
    if (page === 'teacher-courses' || page === 'admin-courses')
        return (
            <svg {...common}>
                <path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H20v17H7.5A2.5 2.5 0 0 0 5 21.5v-17Z" />
                <path d="M5 5h12M9 9h7M9 13h5" />
            </svg>
        );
    if (page === 'teacher-materials')
        return (
            <svg {...common}>
                <path d="M4 4.5A2.5 2.5 0 0 1 6.5 2H20v17H6.5A2.5 2.5 0 0 0 4 21.5v-17Z" />
                <path d="M9 7h7M9 11h7M9 15h4" />
            </svg>
        );
    if (page === 'admin-activity')
        return (
            <svg {...common}>
                <path d="M3 12h4l3-8 4 16 3-8h4" />
            </svg>
        );
    return (
        <svg {...common}>
            <circle cx="9" cy="8" r="3" />
            <path d="M3.5 20v-1.5A5.5 5.5 0 0 1 9 13h1M16 11a3 3 0 1 0 0-6m1 8a5 5 0 0 1 4 5v2h-6" />
        </svg>
    );
}

type DashboardStatKind = 'users' | 'students' | 'teachers' | 'courses' | 'enrollments' | 'revenue';
function DashboardStatIcon({ kind }: { kind: DashboardStatKind }) {
    const common = {
        width: 20,
        height: 20,
        viewBox: '0 0 24 24',
        fill: 'none',
        stroke: 'currentColor',
        strokeWidth: 1.8,
        strokeLinecap: 'round' as const,
        strokeLinejoin: 'round' as const,
        'aria-hidden': true as const,
    };
    if (kind === 'users')
        return (
            <svg {...common}>
                <circle cx="9" cy="8" r="3" />
                <path d="M3.5 20v-1.5A5.5 5.5 0 0 1 9 13h1M16 11a3 3 0 1 0 0-6m1 8a5 5 0 0 1 4 5v2h-6" />
            </svg>
        );
    if (kind === 'students')
        return (
            <svg {...common}>
                <path d="m3 9 9-5 9 5-9 5-9-5Z" />
                <path d="M7 11.2v4.3c2.8 2.3 7.2 2.3 10 0v-4.3M21 9v6" />
            </svg>
        );
    if (kind === 'teachers')
        return (
            <svg {...common}>
                <circle cx="12" cy="8" r="3.5" />
                <path d="M5 20a7 7 0 0 1 14 0M17 4l1.5 1.5L21 3" />
            </svg>
        );
    if (kind === 'courses')
        return (
            <svg {...common}>
                <path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H20v17H7.5A2.5 2.5 0 0 0 5 21.5v-17Z" />
                <path d="M5 5h12M9 9h7M9 13h5" />
            </svg>
        );
    if (kind === 'enrollments')
        return (
            <svg {...common}>
                <path d="M6 3h9l4 4v14H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" />
                <path d="M14 3v5h5M8 13h7M8 17l2 2 4-4" />
            </svg>
        );
    return (
        <svg {...common}>
            <rect x="3" y="5" width="18" height="15" rx="2" />
            <path d="M3 10h18M7 15h4M16 3v4M8 3v4" />
        </svg>
    );
}

function AdminActivityEntry({ activity }: { activity: AdminActivity }) {
    const isError = activity.activity_type === 'error';
    const label = isError ? 'Error' : activity.activity_type === 'student' ? 'Pendaftaran' : 'Kursus baru';
    return (
        <article>
            <span className={activity.activity_type}>{label}</span>
            <p>
                {isError ? (
                    <>
                        HTTP error pada <strong>{activity.course}</strong>
                    </>
                ) : (
                    <>
                        <strong>
                            {activity.name ?? (activity.activity_type === 'student' ? 'Student' : 'Teacher')}
                        </strong>
                        {activity.activity_type === 'student' ? ' mendaftar di ' : ' membuat kursus '}
                        <strong>{activity.course}</strong>
                    </>
                )}
                {isError && activity.request_id && <small>Request ID: {activity.request_id}</small>}
            </p>
            <time>{formatDate(activity.activity_time)}</time>
        </article>
    );
}

function CourseCover({ course, width = 700 }: { course: Pick<Course, 'image' | 'title' | 'tags'>; width?: number }) {
    const [coverState, setCoverState] = useState<'loading' | 'ready' | 'failed'>('loading');
    const src = course.image ? imageUrl(course.image, width) : '';

    useEffect(() => {
        setCoverState(src ? 'loading' : 'failed');
        if (!src) return;
        const timeout = window.setTimeout(
            () => setCoverState((state) => (state === 'loading' ? 'failed' : state)),
            4500,
        );
        return () => window.clearTimeout(timeout);
    }, [src]);

    return (
        <>
            {coverState !== 'ready' && (
                <div className="gc-course-art-fallback" aria-hidden="true">
                    <span>GramCourse · Kursus</span>
                    <TechIcon name={course.tags[0] ?? 'course'} />
                    <strong>{course.tags[0] ?? 'Belajar'}</strong>
                    <small>{course.title}</small>
                </div>
            )}
            {src && (
                <img
                    className={coverState === 'ready' ? 'gc-course-cover-image ready' : 'gc-course-cover-image'}
                    src={src}
                    alt=""
                    loading="eager"
                    onLoad={() => setCoverState('ready')}
                    onError={() => setCoverState('failed')}
                />
            )}
        </>
    );
}

export default function Welcome({ laravelVersion, courses: courseRecords = [] }: Props) {
    const [page, setPage] = useState('home');
    const [studentActiveSection, setStudentActiveSection] = useState('dashboard');
    const [activityFilter, setActivityFilter] = useState<'all' | 'errors'>('all');
    const [mobileNavOpen, setMobileNavOpen] = useState(false);
    const [openFaq, setOpenFaq] = useState<number | null>(null);
    const [activeTags, setActiveTags] = useState<string[]>([]);
    const [search, setSearch] = useState('');
    const [filtersReady, setFiltersReady] = useState(false);
    const [selected, setSelected] = useState<Course | null>(null);
    const [user, setUser] = useState<UserSummary | null>(null);
    const [detailLessons, setDetailLessons] = useState<
        Array<{ id: number; title: string; description: string; material: string; video_url?: string | null }>
    >([]);
    const [lessonState, setLessonState] = useState<'loading' | 'ready' | 'locked' | 'error'>('loading');
    const [activeLessonId, setActiveLessonId] = useState<number | null>(null);
    const [enrolledIds, setEnrolledIds] = useState<number[]>([]);
    const [checkoutOpen, setCheckoutOpen] = useState(false);
    const [paymentMethod, setPaymentMethod] = useState('');
    const [termsAccepted, setTermsAccepted] = useState(false);
    const [receipt, setReceipt] = useState<{ code: string; date: string; method: string; course: Course } | null>(null);
    const [managingCourseId, setManagingCourseId] = useState<number | null>(null);
    const [selectedTeacherCourseId, setSelectedTeacherCourseId] = useState<number | null>(null);
    const [managerLoading, setManagerLoading] = useState(false);
    const [managerError, setManagerError] = useState('');
    const [managerLessons, setManagerLessons] = useState<Lesson[]>([]);
    const [dashboard, setDashboard] = useState<Record<string, unknown> | null>(null);
    const [teacherStudents, setTeacherStudents] = useState<TeacherStudent[]>([]);
    const [teacherStudentsState, setTeacherStudentsState] = useState<'idle' | 'loading' | 'ready' | 'error'>('idle');
    const [notice, setNotice] = useState('');
    const [loginOpen, setLoginOpen] = useState(false);
    const [authMode, setAuthMode] = useState<'login' | 'register'>('login');
    const auth = useForm({ username: '', password: '', role: 'student' });
    const lessonForm = useForm({ course_id: 0, title: '', description: '', material: '', video_url: '', order: 1 });
    const enrollmentForm = useForm({ course_id: 0, payment_method: '' });
    const pageCourses = useMemo(() => {
        return courseRecords.map((record) => {
            const tags = parseTags(record.tags);
            return {
                ...record,
                image: record.thumbnail,
                teacher: record.teacher ?? 'GramCourse',
                category: tags[0] ?? 'course',
                lesson_titles:
                    record.lesson_titles
                        ?.split('||')
                        .map((title) => title.trim())
                        .filter(Boolean) ?? [],
                tags,
            };
        });
    }, [courseRecords]);
    const categories = useMemo(() => [...new Set(pageCourses.flatMap((course) => course.tags))].sort(), [pageCourses]);
    const homeCourses = useMemo(() => {
        const publicCourses = pageCourses.filter((course) => course.title !== 'Materi Privat Teacher Kedua');
        return publicCourses.length > 0 ? publicCourses : pageCourses;
    }, [pageCourses]);
    const homeCurriculumCourse = useMemo(
        () => homeCourses.find((course) => course.lesson_titles?.length) ?? homeCourses[0],
        [homeCourses],
    );
    const filtered = useMemo(
        () =>
            pageCourses.filter(
                (course) =>
                    activeTags.every((item) => course.tags.includes(item)) &&
                    `${course.title} ${course.description} ${course.tags.join(' ')}`
                        .toLowerCase()
                        .includes(search.trim().toLowerCase()),
            ),
        [activeTags, search, pageCourses],
    );
    const teacherCourses =
        user?.role === 'teacher' && dashboard && Array.isArray(dashboard.courses)
            ? (dashboard.courses as TeacherCourseSummary[])
            : [];
    const selectedTeacherCourse =
        teacherCourses.find((course) => course.id === selectedTeacherCourseId) ?? teacherCourses[0];
    const teacherStudentCount = teacherCourses.reduce((total, course) => total + (course.students ?? 0), 0);
    const teacherEstimatedEarnings = teacherCourses.reduce(
        (total, course) => total + (course.price ?? 0) * (course.students ?? 0),
        0,
    );
    const teacherLessonCount = teacherCourses.reduce((total, course) => total + (course.lessons ?? 0), 0);
    const studentCourses =
        user?.role === 'student' && dashboard && Array.isArray(dashboard.data)
            ? (dashboard.data as StudentCourseSummary[])
            : [];
    const adminEnrollments =
        user?.role === 'admin' && dashboard && Array.isArray(dashboard.enrollments)
            ? (dashboard.enrollments as AdminEnrollment[])
            : [];
    const adminActivities =
        user?.role === 'admin' && dashboard && Array.isArray(dashboard.recent_activities)
            ? (dashboard.recent_activities as AdminActivity[])
            : [];
    const visibleAdminActivities =
        activityFilter === 'errors'
            ? adminActivities.filter((activity) => activity.activity_type === 'error')
            : adminActivities;
    const isTeacherArea = user?.role === 'teacher' && teacherPages.includes(page as (typeof teacherPages)[number]);
    const isAdminArea = user?.role === 'admin' && adminPages.includes(page as (typeof adminPages)[number]);
    const isStudentDashboard = user?.role === 'student' && (page === 'mycourse' || page === 'dashboard');
    const isRoleDashboard = isTeacherArea || isAdminArea || isStudentDashboard;

    const nav = (target: string) => {
        setPage(target);
        setMobileNavOpen(false);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };
    const reloadDashboard = () => {
        if (!user) return;
        const path =
            user.role === 'student'
                ? '/api/dashboard/student'
                : user.role === 'teacher'
                  ? '/api/dashboard/teacher'
                  : '/api/dashboard/admin';
        fetch(path)
            .then((response) => response.json())
            .then(setDashboard)
            .catch(() => setDashboard({ error: 'Dashboard gagal dimuat.' }));
    };
    const reloadLessons = () => {
        if (!selected?.id) return;
        setLessonState('loading');
        fetch(`/api/courses/${selected.id}/lessons`)
            .then((response) => {
                if (response.status === 401 || response.status === 403) {
                    setLessonState('locked');
                    throw new Error('Materi dikunci untuk akun ini.');
                }
                if (!response.ok) throw new Error('Materi gagal dimuat.');
                return response.json();
            })
            .then((data) => {
                const lessons = data.data ?? [];
                setDetailLessons(lessons);
                setActiveLessonId((current) =>
                    lessons.some((item: Lesson) => item.id === current) ? current : (lessons[0]?.id ?? null),
                );
                setLessonState('ready');
            })
            .catch((error) => {
                if (error.message !== 'Materi dikunci untuk akun ini.') setLessonState('error');
                setDetailLessons([]);
            });
    };
    const loadManagerCourse = async (courseId: number) => {
        setManagerLoading(true);
        setManagerError('');
        try {
            const lessonsResponse = await fetch(`/api/courses/${courseId}/lessons`);
            if (!lessonsResponse.ok) throw new Error('Data materi gagal dimuat.');
            const lessonsData = await lessonsResponse.json();
            setManagerLessons(lessonsData.data ?? []);
        } catch {
            setManagerError('Materi kursus gagal dimuat. Periksa koneksi lalu coba lagi.');
        } finally {
            setManagerLoading(false);
        }
    };
    const openLessonManager = (courseId: number) => {
        setManagingCourseId(courseId);
        setManagerLessons([]);
        void loadManagerCourse(courseId);
    };

    useEffect(() => {
        if (page !== 'teacher-materials' || !selectedTeacherCourse) return;
        let current = true;
        setManagerLoading(true);
        setManagerError('');
        setManagerLessons([]);
        fetch(`/api/courses/${selectedTeacherCourse.id}/lessons`)
            .then((response) => {
                if (!response.ok) throw new Error();
                return response.json();
            })
            .then((data) => {
                if (current) setManagerLessons(data.data ?? []);
            })
            .catch(() => {
                if (current) setManagerError('Materi kursus gagal dimuat. Coba muat ulang halaman.');
            })
            .finally(() => {
                if (current) setManagerLoading(false);
            });
        return () => {
            current = false;
        };
    }, [page, selectedTeacherCourse?.id]);

    useEffect(() => {
        fetch('/api/me')
            .then((response) => response.json())
            .then((data) => {
                const currentUser = data.user ?? null;
                setUser(currentUser);
                if (currentUser?.role === 'teacher' || currentUser?.role === 'admin') setPage('dashboard');
            })
            .catch(() => setUser(null));
    }, []);

    useEffect(() => {
        const selectors: Record<string, string> = {
            home: '.gc-home-catalog, .gc-home-curriculum, .gc-home-faq, .gc-home-close',
            course: '.gc-catalog-header, .gc-catalog-filters, .gc-course-heading, .gc-course-card, .gc-empty',
            about: '.gc-about-hero, .gc-about-categories',
        };
        const selector = selectors[page];
        if (!selector) return;
        const sections = document.querySelectorAll<HTMLElement>(selector);
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window))
            return;

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -32px 0px' },
        );

        sections.forEach((section) => {
            section.classList.add('gc-reveal');
            observer.observe(section);
        });

        return () => observer.disconnect();
    }, [page]);

    useEffect(() => {
        const readFilters = () => {
            const params = new URLSearchParams(window.location.search);
            const legacyTag = params.get('tag');
            const tags = (params.get('tags') ?? legacyTag ?? '')
                .split(',')
                .map((item) => item.trim().toLowerCase())
                .filter(Boolean);
            setSearch(params.get('search') ?? '');
            setActiveTags([...new Set(tags)]);
            setFiltersReady(true);
        };
        readFilters();
        window.addEventListener('popstate', readFilters);
        return () => window.removeEventListener('popstate', readFilters);
    }, []);

    useEffect(() => {
        if (!filtersReady) return;
        const url = new URL(window.location.href);
        const query = new URLSearchParams(url.search);
        if (search.trim()) query.set('search', search.trim());
        else query.delete('search');
        if (activeTags.length) {
            query.set('tags', activeTags.join(','));
            query.delete('tag');
        } else {
            query.delete('tags');
            query.delete('tag');
        }
        const nextQuery = query.toString();
        window.history.replaceState(
            window.history.state,
            '',
            `${url.pathname}${nextQuery ? `?${nextQuery}` : ''}${url.hash}`,
        );
    }, [activeTags, filtersReady, search]);

    useEffect(() => {
        if (user?.role !== 'student') {
            setEnrolledIds([]);
            return;
        }
        fetch('/api/my-courses')
            .then((response) => (response.ok ? response.json() : Promise.reject()))
            .then((data) => setEnrolledIds((data.data ?? []).map((course: { id: number }) => course.id)))
            .catch(() => setEnrolledIds([]));
    }, [user]);

    useEffect(() => {
        if (isTeacherArea && user?.role === 'teacher') {
            fetch('/api/dashboard/teacher')
                .then((response) => response.json())
                .then(setDashboard)
                .catch(() => setDashboard({ error: 'Dashboard gagal dimuat.' }));
            return;
        }
        if (page === 'dashboard' && user?.role === 'student') {
            setPage('mycourse');
            return;
        }
        if (isAdminArea) {
            fetch('/api/dashboard/admin')
                .then((response) => response.json())
                .then(setDashboard)
                .catch(() => setDashboard({ error: 'Dashboard gagal dimuat.' }));
        }
        if (page === 'mycourse' && user?.role === 'student') {
            setDashboard(null);
            fetch('/api/my-courses')
                .then((response) => {
                    if (!response.ok) throw new Error('Kursus gagal dimuat.');
                    return response.json();
                })
                .then(setDashboard)
                .catch(() => setDashboard({ error: 'Kursus gagal dimuat.' }));
        }
    }, [isAdminArea, isTeacherArea, page, user]);

    useEffect(() => {
        if (!['dashboard', 'teacher-students'].includes(page) || user?.role !== 'teacher') {
            setTeacherStudents([]);
            setTeacherStudentsState('idle');
            return;
        }
        setTeacherStudentsState('loading');
        fetch('/api/dashboard/teacher/students')
            .then((response) => {
                if (!response.ok) throw new Error('Student tidak dapat dimuat.');
                return response.json();
            })
            .then((data) => {
                setTeacherStudents(data.students ?? []);
                setTeacherStudentsState('ready');
            })
            .catch(() => setTeacherStudentsState('error'));
    }, [page, user]);

    useEffect(() => {
        if (page !== 'detail' || !selected?.id) return;
        fetch(`/api/courses/${selected.id}`)
            .then((response) => response.json())
            .then((data) => {
                setSelected((current) =>
                    current
                        ? {
                              ...current,
                              ...data,
                              image: data.thumbnail ?? current.image,
                              teacher: data.teacher ?? current.teacher,
                          }
                        : current,
                );
            })
            .catch(() => setNotice('Detail kursus gagal dimuat.'));
        lessonForm.setData('course_id', selected.id);
        reloadLessons();
    }, [page, selected?.id]);

    return (
        <>
            <Head title={page === 'home' ? 'GramCourse | Home' : `${page} | GramCourse`} />
            <div className={`gramcourse ${page === 'home' ? 'gc-home-route' : ''}`}>
                <header className={`gc-navbar ${isRoleDashboard ? 'gc-dashboard-navbar' : ''}`}>
                    {isRoleDashboard ? (
                        <div className="gc-dashboard-navbar-inner">
                            <button className="gc-dashboard-back" onClick={() => nav('home')}>
                                <span aria-hidden="true">←</span>Kembali ke halaman utama
                            </button>
                            <div className="gc-dashboard-account">
                                <img
                                    className="gc-user-avatar"
                                    src={profileImageUrl(user?.photo)}
                                    alt=""
                                    onError={(event) => {
                                        event.currentTarget.src = defaultProfileImage;
                                    }}
                                />
                                <span className="gc-user-name">{user?.username}</span>
                                <button
                                    className="gc-login gc-logout"
                                    onClick={() =>
                                        router.post(
                                            '/logout',
                                            {},
                                            {
                                                onSuccess: () => {
                                                    setUser(null);
                                                    nav('home');
                                                },
                                            },
                                        )
                                    }
                                >
                                    Keluar
                                </button>
                            </div>
                        </div>
                    ) : (
                        <div className="gc-navbar-inner">
                            <button className="gc-logo" onClick={() => nav('home')}>
                                GRAMCOURSE
                            </button>
                            <button
                                className="gc-mobile-menu"
                                aria-label={mobileNavOpen ? 'Tutup menu' : 'Buka menu'}
                                aria-expanded={mobileNavOpen}
                                onClick={() => setMobileNavOpen((open) => !open)}
                            >
                                <span />
                                <span />
                            </button>
                            <nav className={`gc-nav ${mobileNavOpen ? 'open' : ''}`} aria-label="Navigasi utama">
                                <button className={page === 'home' ? 'active' : ''} onClick={() => nav('home')}>
                                    {user?.role === 'teacher' ? 'Halaman utama' : 'Beranda'}
                                </button>
                                <button
                                    className={page === 'course' || page === 'detail' ? 'active' : ''}
                                    onClick={() => nav('course')}
                                >
                                    Kursus
                                </button>
                                {user && (
                                    <button
                                        className={
                                            page === 'dashboard' || (user.role === 'student' && page === 'mycourse')
                                                ? 'active'
                                                : ''
                                        }
                                        onClick={() => nav(user.role === 'student' ? 'mycourse' : 'dashboard')}
                                    >
                                        Dashboard
                                    </button>
                                )}
                                <button className={page === 'about' ? 'active' : ''} onClick={() => nav('about')}>
                                    Tentang
                                </button>
                                {user ? (
                                    <>
                                        <img
                                            className="gc-user-avatar"
                                            src={profileImageUrl(user.photo)}
                                            alt=""
                                            onError={(event) => {
                                                event.currentTarget.src = defaultProfileImage;
                                            }}
                                        />
                                        <span className="gc-user-name">{user.username}</span>
                                        <button
                                            className="gc-login gc-logout"
                                            onClick={() =>
                                                router.post(
                                                    '/logout',
                                                    {},
                                                    {
                                                        onSuccess: () => {
                                                            setUser(null);
                                                            nav('home');
                                                        },
                                                    },
                                                )
                                            }
                                        >
                                            Keluar
                                        </button>
                                    </>
                                ) : (
                                    <button
                                        className="gc-login"
                                        onClick={() => {
                                            setMobileNavOpen(false);
                                            setAuthMode('login');
                                            setLoginOpen(true);
                                        }}
                                    >
                                        Masuk
                                    </button>
                                )}
                            </nav>
                        </div>
                    )}
                </header>

                {page === 'home' && (
                    <main className="gc-home">
                        <section className="gc-handbill" aria-labelledby="gc-home-title">
                            <div className="gc-handbill-grid">
                                <div className="gc-handbill-copy">
                                    <h1 id="gc-home-title">Pilih kelas dari materi yang akan dipelajari.</h1>
                                    <p className="gc-handbill-intro">
                                        Cek topik, materi, pengajar, dan harga sebelum mendaftar.
                                    </p>
                                    <div className="gc-handbill-actions">
                                        <button className="gc-handbill-cta" onClick={() => nav('course')}>
                                            Lihat katalog kursus <span aria-hidden="true">↗</span>
                                        </button>
                                        <button className="gc-handbill-secondary" onClick={() => nav('about')}>
                                            Cara kerja GramCourse
                                        </button>
                                    </div>
                                </div>
                                {homeCourses[0] ? (
                                    <div className="gc-hero-collage">
                                        <button
                                            className="gc-hero-featured"
                                            onClick={() => {
                                                setSelected(homeCourses[0]);
                                                nav('detail');
                                            }}
                                            aria-label={`Lihat kursus ${homeCourses[0].title}`}
                                        >
                                            <CourseCover course={homeCourses[0]} width={900} />
                                            <span className="gc-hero-image-caption">
                                                <strong>{homeCourses[0].title}</strong>
                                                <span>
                                                    {homeCourses[0].what_you_learn || homeCourses[0].description}
                                                </span>
                                            </span>
                                        </button>
                                        <div className="gc-hero-side">
                                            {homeCourses[1] ? (
                                                <button
                                                    className="gc-hero-secondary-course"
                                                    onClick={() => {
                                                        setSelected(homeCourses[1]);
                                                        nav('detail');
                                                    }}
                                                    aria-label={`Lihat kursus ${homeCourses[1].title}`}
                                                >
                                                    <CourseCover course={homeCourses[1]} width={600} />
                                                    <span>{homeCourses[1].title}</span>
                                                </button>
                                            ) : (
                                                <div className="gc-hero-detail-card">
                                                    <span>Detail kelas</span>
                                                    <strong>Cek materi, pengajar, dan harga sebelum mendaftar.</strong>
                                                </div>
                                            )}
                                            <div className="gc-hero-course-note">
                                                {homeCourses[2] ? (
                                                    <button
                                                        onClick={() => {
                                                            setSelected(homeCourses[2]);
                                                            nav('detail');
                                                        }}
                                                        aria-label={`Lihat kursus ${homeCourses[2].title}`}
                                                    >
                                                        <CourseCover course={homeCourses[2]} width={600} />
                                                        <strong>{homeCourses[2].title}</strong>
                                                        <span>
                                                            {homeCourses[2].what_you_learn ||
                                                                homeCourses[2].description}
                                                        </span>
                                                    </button>
                                                ) : (
                                                    <div className="gc-hero-detail-card">
                                                        <span>Informasi kursus</span>
                                                        <strong>
                                                            Buka detail kursus untuk melihat topik, pengajar, materi,
                                                            dan harga.
                                                        </strong>
                                                    </div>
                                                )}
                                            </div>
                                        </div>
                                    </div>
                                ) : (
                                    <div className="gc-featured-empty">
                                        <span>Katalog GramCourse</span>
                                        <h2>Kursus sedang disiapkan</h2>
                                        <p>Kembali lagi untuk melihat pilihan kelas yang tersedia.</p>
                                        <button onClick={() => nav('course')}>Buka katalog</button>
                                    </div>
                                )}
                            </div>
                        </section>

                        <section className="gc-home-catalog" aria-labelledby="gc-home-courses-title">
                            <header className="gc-home-section-head">
                                <div>
                                    <h2 id="gc-home-courses-title">Pilihan kursus lainnya</h2>
                                </div>
                            </header>
                            {homeCourses.length > 1 ? (
                                <div className="gc-home-course-grid">
                                    {homeCourses.slice(1).map((course, index) => (
                                        <button
                                            className={`gc-home-course gc-home-course-${index + 1}`}
                                            key={course.id ?? course.title}
                                            onClick={() => {
                                                setSelected(course);
                                                nav('detail');
                                            }}
                                        >
                                            <div className="gc-home-course-image">
                                                <CourseCover course={course} />
                                            </div>
                                            <div className="gc-home-course-copy">
                                                <div className="gc-home-course-tags">
                                                    {course.tags.slice(0, 2).map((tag) => (
                                                        <span className={`gc-home-tech-tag ${tag}`} key={tag}>
                                                            <TechIcon name={tag} />
                                                            {tag}
                                                        </span>
                                                    ))}
                                                </div>
                                                <h3>{course.title}</h3>
                                                <p>{course.what_you_learn || course.description}</p>
                                                <div className="gc-home-course-instructor">
                                                    Pengajar: {teacherDisplayName(course.teacher)}
                                                </div>
                                                <div className="gc-home-course-meta">
                                                    <strong>{money(course.price)}</strong>
                                                    <span>Detail kelas</span>
                                                </div>
                                            </div>
                                        </button>
                                    ))}
                                </div>
                            ) : (
                                <p className="gc-home-catalog-note">
                                    {homeCourses.length
                                        ? 'Kursus pertama sudah tampil di atas. Buka katalog untuk melihat kelas lainnya.'
                                        : 'Belum ada kursus di katalog.'}
                                </p>
                            )}
                        </section>

                        {homeCurriculumCourse && (
                            <section className="gc-home-curriculum" aria-labelledby="gc-home-curriculum-title">
                                <div className="gc-home-curriculum-copy">
                                    <h2 id="gc-home-curriculum-title">Lihat isi kelas sebelum memilih.</h2>
                                    <h3>{homeCurriculumCourse.title}</h3>
                                    <p>{homeCurriculumCourse.what_you_learn || homeCurriculumCourse.description}</p>
                                    <div className="gc-home-curriculum-meta">
                                        <span>Pengajar: {teacherDisplayName(homeCurriculumCourse.teacher)}</span>
                                        <strong>{money(homeCurriculumCourse.price)}</strong>
                                    </div>
                                    <button
                                        onClick={() => {
                                            setSelected(homeCurriculumCourse);
                                            nav('detail');
                                        }}
                                    >
                                        Lihat detail kursus
                                    </button>
                                </div>
                                <div className="gc-home-lesson-panel">
                                    <h3>Materi yang dibahas</h3>
                                    <ul
                                        className="gc-home-lesson-preview"
                                        aria-label={`Materi ${homeCurriculumCourse.title}`}
                                    >
                                        {(homeCurriculumCourse.lesson_titles?.length
                                            ? homeCurriculumCourse.lesson_titles
                                            : [homeCurriculumCourse.what_you_learn || homeCurriculumCourse.description]
                                        ).map((title) => (
                                            <li key={title}>{title}</li>
                                        ))}
                                    </ul>
                                </div>
                            </section>
                        )}

                        <section className="gc-home-faq" aria-labelledby="gc-home-faq-title">
                            <h2 id="gc-home-faq-title">Sebelum memilih kelas</h2>
                            {[
                                [
                                    'Apa saja yang bisa saya lihat sebelum mendaftar?',
                                    <>
                                        Detail kursus memuat fokus belajar, pengajar, dan harga.{' '}
                                        {homeCurriculumCourse?.lesson_titles?.length
                                            ? 'Halaman ini juga menampilkan cuplikan judul materi.'
                                            : 'Hasil belajar kursus ditampilkan sebelum kamu mendaftar.'}
                                    </>,
                                ],
                                [
                                    'Kapan materi lengkap bisa diakses?',
                                    <>Materi lengkap tersedia setelah pendaftaran kursus tercatat di akunmu.</>,
                                ],
                                [
                                    'Bagaimana kalau saya masih membandingkan beberapa kelas?',
                                    <>
                                        Buka detail tiap kursus untuk melihat hasil belajar, pengajar, dan harga sebelum
                                        menentukan pilihan.
                                    </>,
                                ],
                            ].map(([question, answer], index) => {
                                const isOpen = openFaq === index;
                                const panelId = `gc-home-faq-answer-${index}`;
                                return (
                                    <div
                                        className={`gc-home-faq-item ${isOpen ? 'open' : ''}`}
                                        key={question as string}
                                    >
                                        <button
                                            className="gc-home-faq-question"
                                            type="button"
                                            aria-expanded={isOpen}
                                            aria-controls={panelId}
                                            onClick={() => setOpenFaq(isOpen ? null : index)}
                                        >
                                            {question as string}
                                            <span aria-hidden="true">+</span>
                                        </button>
                                        <div
                                            className="gc-home-faq-answer"
                                            id={panelId}
                                            aria-hidden={!isOpen}
                                            inert={!isOpen}
                                        >
                                            <div>
                                                <p>{answer}</p>
                                            </div>
                                        </div>
                                    </div>
                                );
                            })}
                        </section>

                        <section className="gc-home-close">
                            <div>
                                <h2>Bandingkan materi kursus.</h2>
                                <p>Buka detail tiap kelas untuk melihat materi, pengajar, dan harga.</p>
                            </div>
                            <button onClick={() => nav('course')}>
                                Lihat katalog <span aria-hidden="true">↗</span>
                            </button>
                        </section>
                    </main>
                )}

                {page === 'course' && (
                    <main className="gc-catalog">
                        <header className="gc-catalog-header">
                            <div>
                                <h1>Kursus untuk skill yang ingin kamu bangun.</h1>
                            </div>
                            <label className="gc-catalog-search">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="10.8" cy="10.8" r="6.8" />
                                    <path d="m16 16 4.2 4.2" />
                                </svg>
                                <input
                                    aria-label="Cari kursus"
                                    value={search}
                                    onChange={(event) => setSearch(event.target.value)}
                                    placeholder="Cari kursus atau topik"
                                />
                                {search && (
                                    <button type="button" aria-label="Hapus pencarian" onClick={() => setSearch('')}>
                                        ×
                                    </button>
                                )}
                            </label>
                        </header>
                        <section className="gc-catalog-filters" aria-labelledby="gc-category-title">
                            <div className="gc-category-heading">
                                <h2 id="gc-category-title">Topik</h2>
                                <button
                                    className={activeTags.length === 0 ? 'active' : ''}
                                    onClick={() => setActiveTags([])}
                                    aria-pressed={activeTags.length === 0}
                                >
                                    Semua
                                </button>
                            </div>
                            <div className="gc-tags">
                                {categories.map((item) => (
                                    <button
                                        key={item}
                                        aria-pressed={activeTags.includes(item)}
                                        className={`gc-tag ${item} ${activeTags.includes(item) ? 'selected' : ''}`}
                                        onClick={() =>
                                            setActiveTags((current) =>
                                                current.includes(item)
                                                    ? current.filter((tagName) => tagName !== item)
                                                    : [...current, item],
                                            )
                                        }
                                    >
                                        <TechIcon name={item} />
                                        {item}
                                    </button>
                                ))}
                            </div>
                            {activeTags.length > 0 && (
                                <div className="gc-filter-summary">
                                    <span>{activeTags.length} topik dipilih</span>
                                    <button onClick={() => setActiveTags([])}>Hapus filter</button>
                                </div>
                            )}
                        </section>
                        <div className="gc-course-heading">
                            <h2>Kursus tersedia</h2>
                            <span>{filtered.length} kelas</span>
                        </div>
                        {filtered.length ? (
                            <div className="gc-course-grid">
                                {filtered.map((course) => (
                                    <button
                                        className="gc-course-card"
                                        key={course.id ?? course.title}
                                        onClick={() => {
                                            setSelected(course);
                                            setPage('detail');
                                        }}
                                    >
                                        <div className="gc-card-image">
                                            <CourseCover course={course} />
                                            <div className="gc-card-image-meta">
                                                {course.tags[0] && (
                                                    <span className={`gc-card-category ${course.tags[0]}`}>
                                                        <TechIcon name={course.tags[0]} />
                                                        {course.tags[0]}
                                                    </span>
                                                )}
                                                <span className="gc-card-rating">★ {course.rating}</span>
                                            </div>
                                        </div>
                                        <div className="gc-card-content">
                                            <div className="gc-card-tags">
                                                {course.tags.slice(1, 3).map((item) => (
                                                    <span className={`gc-tag ${item}`} key={item}>
                                                        <TechIcon name={item} />
                                                        {item}
                                                    </span>
                                                ))}
                                            </div>
                                            <div className="gc-card-title-row">
                                                <h3>{course.title}</h3>
                                            </div>
                                            <p>{course.what_you_learn || course.description}</p>
                                            <div className="gc-card-instructor">
                                                <span>Pengajar: {teacherDisplayName(course.teacher)}</span>
                                            </div>
                                            <div className="gc-card-price">
                                                <strong>{money(course.price)}</strong>
                                                <span>
                                                    Lihat kelas <b aria-hidden="true">↗</b>
                                                </span>
                                            </div>
                                        </div>
                                    </button>
                                ))}
                            </div>
                        ) : (
                            <div className="gc-empty">
                                <h3>Kursus belum ditemukan</h3>
                                <p>Coba kata kunci lain atau hapus filter topik.</p>
                                <button
                                    onClick={() => {
                                        setSearch('');
                                        setActiveTags([]);
                                    }}
                                >
                                    Hapus pencarian dan filter
                                </button>
                            </div>
                        )}
                    </main>
                )}

                {page === 'detail' && selected && (
                    <main className="gc-detail">
                        <button className="gc-back" onClick={() => nav('course')}>
                            ← Kembali ke kursus
                        </button>
                        <div className="gc-detail-panel">
                            <img src={imageUrl(selected.image, 1000)} alt="" />
                            <div>
                                <span className="gc-detail-kicker">GRAMCOURSE · KURSUS</span>
                                <h1>{selected.title}</h1>
                                <p>{selected.long_description || selected.description}</p>
                                <div className="gc-detail-instructor">
                                    <img
                                        src={profileImageUrl(selected.teacher_photo)}
                                        alt={`Foto profil ${selected.teacher}`}
                                        onError={(event) => {
                                            event.currentTarget.src = defaultProfileImage;
                                        }}
                                    />
                                    <span>
                                        <small>Instruktur</small>
                                        <strong>{selected.teacher}</strong>
                                    </span>
                                </div>
                                <strong>{money(selected.price)}</strong>
                                {user?.role === 'student' &&
                                    selected.id &&
                                    (enrolledIds.includes(selected.id) ? (
                                        <button className="gc-primary" onClick={() => nav('reader')}>
                                            Lanjut belajar
                                        </button>
                                    ) : (
                                        <button
                                            className="gc-primary"
                                            onClick={() => {
                                                setPaymentMethod('');
                                                setTermsAccepted(false);
                                                setCheckoutOpen(true);
                                            }}
                                        >
                                            Beli kursus
                                        </button>
                                    ))}
                                {!user && (
                                    <button
                                        className="gc-primary"
                                        onClick={() => {
                                            setAuthMode('login');
                                            setLoginOpen(true);
                                        }}
                                    >
                                        Masuk untuk membeli
                                    </button>
                                )}
                                {user && user.role !== 'student' && <p>Kursus hanya dapat dibeli oleh akun student.</p>}
                            </div>
                        </div>
                        {learningPoints(selected.what_you_learn).length > 0 && (
                            <section className="gc-detail-lessons gc-learning-outcomes">
                                <h2>Yang Akan Dipelajari</h2>
                                <ol>
                                    {learningPoints(selected.what_you_learn).map((item, index) => (
                                        <li key={`${item}-${index}`}>{item}</li>
                                    ))}
                                </ol>
                            </section>
                        )}
                        <section className="gc-detail-lessons">
                            <h2>Materi Kursus</h2>
                            {lessonState === 'loading' && <p>Memuat materi…</p>}
                            {lessonState === 'locked' && (
                                <div className="gc-locked">
                                    <p>Materi lengkap tersedia untuk student yang sudah terdaftar di kursus ini.</p>
                                    {user?.role === 'student' && selected.id && (
                                        <button
                                            className="gc-primary"
                                            onClick={() => {
                                                setPaymentMethod('');
                                                setTermsAccepted(false);
                                                setCheckoutOpen(true);
                                            }}
                                        >
                                            Daftar dan mulai belajar
                                        </button>
                                    )}
                                </div>
                            )}
                            {lessonState === 'error' && (
                                <p>Materi gagal dimuat. Coba buka ulang halaman detail kursus.</p>
                            )}
                            {lessonState === 'ready' &&
                                (detailLessons.length ? (
                                    <>
                                        <div className="gc-lesson-list">
                                            {detailLessons.map((lesson, index) => (
                                                <button
                                                    key={lesson.id}
                                                    onClick={() => {
                                                        setActiveLessonId(lesson.id);
                                                        nav('reader');
                                                    }}
                                                >
                                                    <span>{String(index + 1).padStart(2, '0')}</span>
                                                    <span>
                                                        <strong>{lesson.title}</strong>
                                                        <small>{lesson.description}</small>
                                                    </span>
                                                    <b>Belajar →</b>
                                                </button>
                                            ))}
                                        </div>
                                        {!enrolledIds.includes(selected.id ?? -1) &&
                                            user?.role !== 'teacher' &&
                                            user?.role !== 'admin' && (
                                                <p className="gc-muted">
                                                    Daftar kursus untuk membuka isi materi dan video.
                                                </p>
                                            )}
                                    </>
                                ) : (
                                    <p>Belum ada materi untuk kursus ini.</p>
                                ))}
                        </section>
                    </main>
                )}

                {page === 'reader' && selected && (
                    <main className="gc-reader-wrap">
                        <button className="gc-back" onClick={() => nav('detail')}>
                            ← Kembali ke detail kursus
                        </button>
                        <header className="gc-reader-heading">
                            <span>SEDANG BELAJAR</span>
                            <h1>{selected.title}</h1>
                        </header>
                        {lessonState === 'locked' ? (
                            <section className="gc-reader-empty">
                                <h2>Materi terkunci</h2>
                                <p>
                                    Akses materi ini hanya tersedia untuk student terdaftar, teacher pemilik kursus, dan
                                    admin.
                                </p>
                            </section>
                        ) : detailLessons.length === 0 ? (
                            <section className="gc-reader-empty">
                                <h2>{lessonState === 'loading' ? 'Memuat materi…' : 'Materi belum tersedia'}</h2>
                                <p>
                                    {lessonState === 'error'
                                        ? 'Materi gagal dimuat. Kembali ke detail dan coba lagi.'
                                        : 'Pengajar belum menambahkan materi untuk kursus ini.'}
                                </p>
                            </section>
                        ) : (
                            <div className="gc-reader">
                                <aside className="gc-reader-sidebar">
                                    <h2>
                                        Daftar Materi <small>{detailLessons.length} bagian</small>
                                    </h2>
                                    {detailLessons.map((lesson, index) => (
                                        <button
                                            key={lesson.id}
                                            className={activeLessonId === lesson.id ? 'selected' : ''}
                                            onClick={() => setActiveLessonId(lesson.id)}
                                        >
                                            <span>{String(index + 1).padStart(2, '0')}</span>
                                            {lesson.title}
                                        </button>
                                    ))}
                                </aside>
                                {(() => {
                                    const lesson =
                                        detailLessons.find((item) => item.id === activeLessonId) ?? detailLessons[0];
                                    const video = lesson.video_url?.trim();
                                    const youtubeId = video?.match(
                                        /(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|shorts\/))([\w-]{11})/,
                                    )?.[1];
                                    const safeVideo = video?.startsWith('https://') ? video : '';
                                    return (
                                        <article className="gc-reader-content">
                                            {youtubeId && (
                                                <div className="gc-video">
                                                    <iframe
                                                        src={`https://www.youtube-nocookie.com/embed/${youtubeId}`}
                                                        title={`Video: ${lesson.title}`}
                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                        allowFullScreen
                                                    />
                                                </div>
                                            )}
                                            {safeVideo && !youtubeId && (
                                                <video className="gc-video-file" controls src={safeVideo}>
                                                    Browser tidak mendukung pemutaran video.
                                                </video>
                                            )}
                                            <span className="gc-detail-kicker">
                                                MATERI {String(detailLessons.indexOf(lesson) + 1).padStart(2, '0')}
                                            </span>
                                            <h2>{lesson.title}</h2>
                                            {lesson.description && (
                                                <p className="gc-reader-description">{lesson.description}</p>
                                            )}
                                            <div className="gc-material">
                                                {lesson.material || 'Belum ada isi materi.'}
                                            </div>
                                            <footer>
                                                <button
                                                    disabled={detailLessons.indexOf(lesson) === 0}
                                                    onClick={() =>
                                                        setActiveLessonId(
                                                            detailLessons[detailLessons.indexOf(lesson) - 1]?.id,
                                                        )
                                                    }
                                                >
                                                    ← Materi sebelumnya
                                                </button>
                                                <button
                                                    disabled={
                                                        detailLessons.indexOf(lesson) === detailLessons.length - 1
                                                    }
                                                    onClick={() =>
                                                        setActiveLessonId(
                                                            detailLessons[detailLessons.indexOf(lesson) + 1]?.id,
                                                        )
                                                    }
                                                >
                                                    Materi berikutnya →
                                                </button>
                                            </footer>
                                        </article>
                                    );
                                })()}
                            </div>
                        )}
                    </main>
                )}

                {page === 'about' && (
                    <main className="gc-about">
                        <section className="gc-about-hero">
                            <div className="gc-about-copy">
                                <h1>Cara kerja GramCourse</h1>
                                <p>Bandingkan topik, materi, pengajar, dan harga sebelum memilih kelas.</p>
                                <button type="button" onClick={() => nav('course')}>
                                    Lihat katalog kursus <span aria-hidden="true">↗</span>
                                </button>
                            </div>
                            <div className="gc-about-process">
                                <h2>Dari memilih kelas sampai belajar</h2>
                                <ol>
                                    <li>
                                        <span>01</span>
                                        <div>
                                            <h3>Pilih topik</h3>
                                            <p>Buka kategori yang sesuai dengan materi yang ingin kamu pelajari.</p>
                                        </div>
                                    </li>
                                    <li>
                                        <span>02</span>
                                        <div>
                                            <h3>Periksa detail</h3>
                                            <p>Cek daftar materi, nama pengajar, dan harga kursus.</p>
                                        </div>
                                    </li>
                                    <li>
                                        <span>03</span>
                                        <div>
                                            <h3>Daftar dan belajar</h3>
                                            <p>Setelah terdaftar, buka materi kelas dari akunmu.</p>
                                        </div>
                                    </li>
                                </ol>
                            </div>
                        </section>
                        <section className="gc-about-categories" aria-labelledby="gc-about-categories-title">
                            <div>
                                <h2 id="gc-about-categories-title">Topik kursus yang tersedia</h2>
                                <p>Pilih topik untuk melihat kelas terkait.</p>
                            </div>
                            <div className="gc-about-category-list">
                                {categories.length ? (
                                    categories.map((category) => (
                                        <span className={`gc-about-category ${category}`} key={category}>
                                            <TechIcon name={category} />
                                            {category}
                                        </span>
                                    ))
                                ) : (
                                    <p>Kategori kursus akan tampil di sini setelah tersedia.</p>
                                )}
                            </div>
                            <button type="button" onClick={() => nav('course')}>
                                Lihat semua kursus
                            </button>
                        </section>
                    </main>
                )}

                {page === 'mycourse' && user?.role === 'student' && (
                    <main className="gc-dashboard gc-teacher-workspace gc-student-workspace">
                        <nav className="gc-teacher-side-nav" aria-label="Dashboard student">
                            <div className="gc-teacher-side-brand">
                                <span>GRAMCOURSE</span>
                                <strong>Ruang belajar</strong>
                            </div>
                            {studentNavigation.map((item) => (
                                <button
                                    key={item.page}
                                    type="button"
                                    className={studentActiveSection === item.page ? 'active' : ''}
                                    aria-current={studentActiveSection === item.page ? 'page' : undefined}
                                    onClick={() => setStudentActiveSection(item.page)}
                                >
                                    <span className="gc-teacher-nav-label">
                                        <TeacherNavIcon page={item.page} />
                                        <span>{item.label}</span>
                                    </span>
                                    <i className="gc-teacher-nav-mark" aria-hidden="true" />
                                </button>
                            ))}
                            <button type="button" onClick={() => nav('course')}>
                                <span className="gc-teacher-nav-label">
                                    <TeacherNavIcon page="student-courses" />
                                    <span>Cari kursus</span>
                                </span>
                                <i className="gc-teacher-nav-mark" aria-hidden="true" />
                            </button>
                        </nav>
                        <div className="gc-teacher-main">
                            <header className="gc-teacher-page-heading">
                                <h1>
                                    {studentNavigation.find((item) => item.page === studentActiveSection)?.label ??
                                        'Home'}
                                </h1>
                            </header>
                            <div className="gc-teacher-page-content">
                                {studentActiveSection === 'dashboard' && dashboard && Array.isArray(dashboard.data) && (
                                    <section
                                        className="gc-teacher-summary gc-student-summary"
                                        aria-label="Ringkasan belajar"
                                    >
                                        <article>
                                            <div className="gc-stat-card-head">
                                                <span>Kursus diikuti</span>
                                                <DashboardStatIcon kind="courses" />
                                            </div>
                                            <strong>{studentCourses.length}</strong>
                                        </article>
                                        <article>
                                            <div className="gc-stat-card-head">
                                                <span>Materi tersedia</span>
                                                <DashboardStatIcon kind="enrollments" />
                                            </div>
                                            <strong>
                                                {studentCourses.reduce((total, course) => total + course.lessons, 0)}
                                            </strong>
                                        </article>
                                    </section>
                                )}
                                {studentActiveSection === 'student-courses' && (
                                    <div className="gc-teacher-dashboard-grid gc-student-dashboard-grid single">
                                        <section className="gc-teacher-dashboard-panel gc-student-courses">
                                            <header>
                                                <div>
                                                    <h2>Kursus saya</h2>
                                                    <p>{studentCourses.length} kelas diikuti</p>
                                                </div>
                                                <button type="button" onClick={() => nav('course')}>
                                                    Cari kursus
                                                </button>
                                            </header>
                                            {dashboard && Array.isArray(dashboard.data) ? (
                                                studentCourses.length ? (
                                                    <div className="gc-student-course-list">
                                                        {studentCourses.map((course) => (
                                                            <button
                                                                className="gc-dashboard-row"
                                                                key={course.id}
                                                                onClick={() => {
                                                                    const match = pageCourses.find(
                                                                        (item) => item.id === course.id,
                                                                    );
                                                                    if (match) {
                                                                        setSelected(match);
                                                                        nav('detail');
                                                                    }
                                                                }}
                                                            >
                                                                <img src={imageUrl(course.thumbnail)} alt="" />
                                                                <span>
                                                                    <strong>{course.title}</strong>
                                                                    <small>{course.lessons} materi tersedia</small>
                                                                </span>
                                                                <b>Buka materi</b>
                                                            </button>
                                                        ))}
                                                    </div>
                                                ) : (
                                                    <div className="gc-student-empty">
                                                        <p>Kamu belum terdaftar di kursus apa pun.</p>
                                                        <button className="gc-primary" onClick={() => nav('course')}>
                                                            Cari kursus
                                                        </button>
                                                    </div>
                                                )
                                            ) : dashboard && 'error' in dashboard ? (
                                                <p className="gc-muted">{String(dashboard.error)}</p>
                                            ) : (
                                                <p className="gc-muted">Memuat kursus…</p>
                                            )}
                                        </section>
                                    </div>
                                )}
                            </div>
                        </div>
                    </main>
                )}

                {isTeacherArea && (
                    <main className="gc-dashboard gc-teacher-workspace">
                        <nav className="gc-teacher-side-nav" aria-label="Halaman pengajar">
                            <div className="gc-teacher-side-brand">
                                <span>GRAMCOURSE</span>
                                <strong>Ruang mengajar</strong>
                            </div>
                            {teacherNavigation.map((item) => (
                                <button
                                    key={item.page}
                                    type="button"
                                    className={page === item.page ? 'active' : ''}
                                    aria-current={page === item.page ? 'page' : undefined}
                                    onClick={() => nav(item.page)}
                                >
                                    <span className="gc-teacher-nav-label">
                                        <TeacherNavIcon page={item.page} />
                                        <span>{item.label}</span>
                                    </span>
                                    <i className="gc-teacher-nav-mark" aria-hidden="true" />
                                </button>
                            ))}
                        </nav>
                        <div className="gc-teacher-main">
                            <header className="gc-teacher-page-heading">
                                <div>
                                    <h1>{teacherNavigation.find((item) => item.page === page)?.title}</h1>
                                </div>
                            </header>
                            <div className="gc-teacher-page-content">
                                {page === 'dashboard' && dashboard && 'courses' in dashboard && (
                                    <>
                                        <section className="gc-teacher-summary" aria-label="Ringkasan pengajar">
                                            <article>
                                                <div className="gc-stat-card-head">
                                                    <span>Kursus aktif</span>
                                                    <DashboardStatIcon kind="courses" />
                                                </div>
                                                <strong>{teacherCourses.length}</strong>
                                            </article>
                                            <article>
                                                <div className="gc-stat-card-head">
                                                    <span>Student terdaftar</span>
                                                    <DashboardStatIcon kind="students" />
                                                </div>
                                                <strong>{teacherStudentCount}</strong>
                                            </article>
                                            <article>
                                                <div className="gc-stat-card-head">
                                                    <span>Materi video</span>
                                                    <DashboardStatIcon kind="enrollments" />
                                                </div>
                                                <strong>{teacherLessonCount}</strong>
                                            </article>
                                            <article>
                                                <div className="gc-stat-card-head">
                                                    <span>Nilai pendaftaran</span>
                                                    <DashboardStatIcon kind="revenue" />
                                                </div>
                                                <strong>{money(teacherEstimatedEarnings)}</strong>
                                            </article>
                                        </section>
                                        <div className="gc-teacher-dashboard-grid">
                                            <section className="gc-teacher-dashboard-panel gc-teacher-enrollment-chart">
                                                <header>
                                                    <div>
                                                        <h2>Pendaftar per kursus</h2>
                                                    </div>
                                                    <button type="button" onClick={() => nav('teacher-students')}>
                                                        Lihat daftar
                                                    </button>
                                                </header>
                                                {teacherCourses.length ? (
                                                    <div className="gc-teacher-bars">
                                                        {teacherCourses.map((course) => (
                                                            <div className="gc-teacher-bar-row" key={course.id}>
                                                                <span title={course.title}>{course.title}</span>
                                                                <div>
                                                                    <i
                                                                        style={{
                                                                            width: `${(Math.max(course.students ?? 0, teacherStudentCount ? 4 : 0) / Math.max(...teacherCourses.map((item) => item.students ?? 0), 1)) * 100}%`,
                                                                        }}
                                                                    />
                                                                </div>
                                                                <strong>{course.students ?? 0}</strong>
                                                            </div>
                                                        ))}
                                                    </div>
                                                ) : (
                                                    <div className="gc-teacher-empty">
                                                        <h2>Belum ada kursus</h2>
                                                        <p>Buat kursus untuk mulai melihat pendaftaran student.</p>
                                                        <button
                                                            className="gc-primary"
                                                            onClick={() => nav('teacher-courses')}
                                                        >
                                                            Buat kursus
                                                        </button>
                                                    </div>
                                                )}
                                            </section>
                                            <section className="gc-teacher-dashboard-panel gc-teacher-upcoming">
                                                <header>
                                                    <div>
                                                        <h2>Materi kursus</h2>
                                                    </div>
                                                    <button type="button" onClick={() => nav('teacher-materials')}>
                                                        Kelola materi
                                                    </button>
                                                </header>
                                                {teacherCourses.length ? (
                                                    <div className="gc-teacher-course-list">
                                                        {teacherCourses.slice(0, 5).map((course) => (
                                                            <article key={course.id}>
                                                                <div>
                                                                    <strong>{course.title}</strong>
                                                                    <small>{course.lessons ?? 0} materi</small>
                                                                </div>
                                                                <span>{course.students ?? 0} student</span>
                                                            </article>
                                                        ))}
                                                    </div>
                                                ) : (
                                                    <div className="gc-teacher-empty">
                                                        <h2>Belum ada kursus</h2>
                                                        <p>Buat kursus untuk menambahkan materi video.</p>
                                                        <button
                                                            className="gc-primary"
                                                            onClick={() => nav('teacher-courses')}
                                                        >
                                                            Buat kursus
                                                        </button>
                                                    </div>
                                                )}
                                            </section>
                                            <section className="gc-teacher-dashboard-panel gc-teacher-recent-students">
                                                <header>
                                                    <div>
                                                        <h2>Pendaftaran terbaru</h2>
                                                    </div>
                                                    <button type="button" onClick={() => nav('teacher-students')}>
                                                        Lihat semua
                                                    </button>
                                                </header>
                                                {teacherStudentsState === 'loading' && (
                                                    <p className="gc-muted">Memuat pendaftaran…</p>
                                                )}
                                                {teacherStudentsState === 'error' && (
                                                    <p className="gc-muted">Pendaftaran belum dapat dimuat.</p>
                                                )}
                                                {teacherStudentsState === 'ready' &&
                                                    (teacherStudents.length ? (
                                                        <div className="gc-teacher-recent-list">
                                                            {teacherStudents.slice(0, 5).map((item, index) => (
                                                                <article
                                                                    key={`${item.student}-${item.course}-${item.purchase_date}-${index}`}
                                                                >
                                                                    <span aria-hidden="true">
                                                                        {item.student.trim().charAt(0).toUpperCase() ||
                                                                            '?'}
                                                                    </span>
                                                                    <div>
                                                                        <strong>{item.student}</strong>
                                                                        <small>{item.course}</small>
                                                                    </div>
                                                                    <time>{formatDate(item.purchase_date)}</time>
                                                                </article>
                                                            ))}
                                                        </div>
                                                    ) : (
                                                        <div className="gc-teacher-empty">
                                                            <h2>Belum ada student</h2>
                                                            <p>Pendaftaran baru akan tampil di sini.</p>
                                                        </div>
                                                    ))}
                                            </section>
                                            <section className="gc-teacher-dashboard-panel gc-teacher-owned-courses">
                                                <header>
                                                    <div>
                                                        <h2>Kursus kamu</h2>
                                                    </div>
                                                    <button type="button" onClick={() => nav('teacher-courses')}>
                                                        Kelola kursus
                                                    </button>
                                                </header>
                                                {teacherCourses.length ? (
                                                    <div className="gc-teacher-course-list">
                                                        {teacherCourses.slice(0, 5).map((course) => (
                                                            <article key={course.id}>
                                                                <div>
                                                                    <strong>{course.title}</strong>
                                                                    <small>{course.lessons ?? 0} materi</small>
                                                                </div>
                                                                <span>{course.students ?? 0} student</span>
                                                            </article>
                                                        ))}
                                                    </div>
                                                ) : (
                                                    <div className="gc-teacher-empty">
                                                        <h2>Ruang kursusmu masih kosong</h2>
                                                        <p>Tambahkan kursus pertama untuk mulai mengelola kelas.</p>
                                                        <button
                                                            className="gc-primary"
                                                            onClick={() => nav('teacher-courses')}
                                                        >
                                                            Tambah kursus
                                                        </button>
                                                    </div>
                                                )}
                                            </section>
                                        </div>
                                    </>
                                )}
                                {page === 'teacher-courses' &&
                                    dashboard &&
                                    'courses' in dashboard &&
                                    Array.isArray(dashboard.courses) && (
                                        <CourseEditor
                                            role="teacher"
                                            courses={dashboard.courses as CourseRecord[]}
                                            onDone={() => {
                                                reloadDashboard();
                                                setNotice('Perubahan kursus tersimpan.');
                                            }}
                                        />
                                    )}
                                {page === 'teacher-materials' &&
                                    dashboard &&
                                    'courses' in dashboard &&
                                    Array.isArray(dashboard.courses) && (
                                        <section className="gc-teacher-page-panel gc-teacher-material-page">
                                            <header className="gc-teacher-section-heading">
                                                <div>
                                                    <h2>Materi kursus</h2>
                                                </div>
                                                <span>{teacherCourses.length} kursus</span>
                                            </header>
                                            {teacherCourses.length && selectedTeacherCourse ? (
                                                <>
                                                    <div className="gc-teacher-material-toolbar">
                                                        <label htmlFor="gc-teacher-course-select">
                                                            Pilih kursus
                                                            <select
                                                                id="gc-teacher-course-select"
                                                                value={selectedTeacherCourse.id}
                                                                onChange={(event) =>
                                                                    setSelectedTeacherCourseId(
                                                                        Number(event.target.value),
                                                                    )
                                                                }
                                                            >
                                                                {teacherCourses.map((course) => (
                                                                    <option value={course.id} key={course.id}>
                                                                        {course.title}
                                                                    </option>
                                                                ))}
                                                            </select>
                                                        </label>
                                                        <button
                                                            className="gc-primary"
                                                            type="button"
                                                            onClick={() => openLessonManager(selectedTeacherCourse.id)}
                                                        >
                                                            Isi materi
                                                        </button>
                                                    </div>
                                                    <div className="gc-teacher-material-course">
                                                        <div className="gc-teacher-material-cover">
                                                            <CourseCover
                                                                course={{
                                                                    image: selectedTeacherCourse.thumbnail ?? '',
                                                                    title: selectedTeacherCourse.title,
                                                                    tags: parseTags(selectedTeacherCourse.tags),
                                                                }}
                                                                width={600}
                                                            />
                                                        </div>
                                                        <div>
                                                            <h3>{selectedTeacherCourse.title}</h3>
                                                            <p>
                                                                {managerLessons.length} materi ·{' '}
                                                                {selectedTeacherCourse.students ?? 0} student terdaftar
                                                            </p>
                                                        </div>
                                                    </div>
                                                    {managerLoading ? (
                                                        <div className="gc-teacher-loading">Memuat materi kursus…</div>
                                                    ) : managerError ? (
                                                        <div className="gc-teacher-empty">
                                                            <p>{managerError}</p>
                                                            <button
                                                                className="gc-primary"
                                                                onClick={() =>
                                                                    openLessonManager(selectedTeacherCourse.id)
                                                                }
                                                            >
                                                                Coba lagi
                                                            </button>
                                                        </div>
                                                    ) : managerLessons.length ? (
                                                        <ol className="gc-teacher-material-list">
                                                            {managerLessons.map((lesson, index) => (
                                                                <li key={lesson.id}>
                                                                    <span className="gc-lesson-order">
                                                                        {String(index + 1).padStart(2, '0')}
                                                                    </span>
                                                                    <div>
                                                                        <h3>{lesson.title}</h3>
                                                                        <p>
                                                                            {lesson.description ||
                                                                                'Belum ada deskripsi materi.'}
                                                                        </p>
                                                                    </div>
                                                                    <span
                                                                        className={
                                                                            lesson.video_url
                                                                                ? 'gc-material-video-status ready'
                                                                                : 'gc-material-video-status'
                                                                        }
                                                                    >
                                                                        {lesson.video_url
                                                                            ? 'Video tersedia'
                                                                            : 'Materi teks'}
                                                                    </span>
                                                                </li>
                                                            ))}
                                                        </ol>
                                                    ) : (
                                                        <div className="gc-teacher-material-empty">
                                                            <h3>Belum ada materi di kursus ini</h3>
                                                            <p>
                                                                Tambahkan materi pertama untuk mulai menyusun isi
                                                                kursus.
                                                            </p>
                                                            <button
                                                                className="gc-primary"
                                                                type="button"
                                                                onClick={() =>
                                                                    openLessonManager(selectedTeacherCourse.id)
                                                                }
                                                            >
                                                                Isi materi
                                                            </button>
                                                        </div>
                                                    )}
                                                </>
                                            ) : (
                                                <div className="gc-teacher-empty">
                                                    <h2>Belum ada kursus</h2>
                                                    <p>Buat kursus dulu untuk menambahkan materi video.</p>
                                                    <button
                                                        className="gc-primary"
                                                        onClick={() => nav('teacher-courses')}
                                                    >
                                                        Buat kursus
                                                    </button>
                                                </div>
                                            )}
                                        </section>
                                    )}
                                {page === 'teacher-students' && (
                                    <section className="gc-teacher-page-panel gc-teacher-roster">
                                        <header className="gc-teacher-section-heading">
                                            <div>
                                                <h2>Daftar pendaftaran</h2>
                                            </div>
                                            <span>{teacherStudents.length} pendaftaran</span>
                                        </header>
                                        {teacherStudentsState === 'loading' && (
                                            <div className="gc-teacher-loading">Memuat daftar student…</div>
                                        )}
                                        {teacherStudentsState === 'error' && (
                                            <div className="gc-teacher-empty">
                                                <h2>Daftar student gagal dimuat</h2>
                                                <p>Coba muat ulang daftar pendaftaran.</p>
                                                <button
                                                    className="gc-primary"
                                                    onClick={() => {
                                                        setTeacherStudentsState('loading');
                                                        fetch('/api/dashboard/teacher/students')
                                                            .then((response) => {
                                                                if (!response.ok) throw new Error();
                                                                return response.json();
                                                            })
                                                            .then((data) => {
                                                                setTeacherStudents(data.students ?? []);
                                                                setTeacherStudentsState('ready');
                                                            })
                                                            .catch(() => setTeacherStudentsState('error'));
                                                    }}
                                                >
                                                    Coba lagi
                                                </button>
                                            </div>
                                        )}
                                        {teacherStudentsState === 'ready' &&
                                            (teacherStudents.length ? (
                                                <div className="gc-roster-table-wrap">
                                                    <table className="gc-roster-table">
                                                        <thead>
                                                            <tr>
                                                                <th>Student</th>
                                                                <th>Kursus</th>
                                                                <th>Tanggal daftar</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            {teacherStudents.map((item, index) => (
                                                                <tr
                                                                    key={`${item.student}-${item.course}-${item.purchase_date}-${index}`}
                                                                >
                                                                    <td>
                                                                        <span className="gc-roster-student">
                                                                            <i aria-hidden="true">
                                                                                {item.student
                                                                                    .trim()
                                                                                    .charAt(0)
                                                                                    .toUpperCase() || '?'}
                                                                            </i>
                                                                            {item.student}
                                                                        </span>
                                                                    </td>
                                                                    <td>{item.course}</td>
                                                                    <td>{formatDate(item.purchase_date)}</td>
                                                                </tr>
                                                            ))}
                                                        </tbody>
                                                    </table>
                                                </div>
                                            ) : (
                                                <div className="gc-teacher-empty">
                                                    <h2>Belum ada pendaftaran</h2>
                                                    <p>
                                                        Daftar student akan muncul saat ada yang bergabung ke kursusmu.
                                                    </p>
                                                </div>
                                            ))}
                                    </section>
                                )}
                                {dashboard && 'error' in dashboard && (
                                    <p className="gc-muted" role="status">
                                        {String(dashboard.error)}
                                    </p>
                                )}
                                {!dashboard && <p className="gc-muted">Memuat data pengajar…</p>}
                            </div>
                        </div>
                    </main>
                )}

                {isAdminArea && (
                    <main className="gc-dashboard gc-teacher-workspace gc-admin-workspace">
                        <nav className="gc-teacher-side-nav" aria-label="Halaman admin">
                            <div className="gc-teacher-side-brand">
                                <span>GRAMCOURSE</span>
                                <strong>Ruang admin</strong>
                            </div>
                            {adminNavigation.map((item) => (
                                <button
                                    key={item.page}
                                    type="button"
                                    className={page === item.page ? 'active' : ''}
                                    aria-current={page === item.page ? 'page' : undefined}
                                    onClick={() => nav(item.page)}
                                >
                                    <span className="gc-teacher-nav-label">
                                        <TeacherNavIcon page={item.page} />
                                        <span>{item.label}</span>
                                    </span>
                                    <i className="gc-teacher-nav-mark" aria-hidden="true" />
                                </button>
                            ))}
                        </nav>
                        <div className="gc-teacher-main">
                            <header className="gc-teacher-page-heading">
                                <h1>{adminNavigation.find((item) => item.page === page)?.title}</h1>
                            </header>
                            <div className="gc-teacher-page-content">
                                {page === 'dashboard' && dashboard && 'counts' in dashboard && (
                                    <>
                                        <section
                                            className="gc-teacher-summary gc-admin-counts"
                                            aria-label="Ringkasan GramCourse"
                                        >
                                            {Object.entries(dashboard.counts as Record<string, number>).map(
                                                ([label, count]) => {
                                                    const kind: DashboardStatKind =
                                                        label === 'users'
                                                            ? 'users'
                                                            : label === 'students'
                                                              ? 'students'
                                                              : label === 'teachers'
                                                                ? 'teachers'
                                                                : label === 'courses'
                                                                  ? 'courses'
                                                                  : 'enrollments';
                                                    return (
                                                        <article key={label}>
                                                            <div className="gc-stat-card-head">
                                                                <span>{dashboardCountLabels[label] ?? label}</span>
                                                                <DashboardStatIcon kind={kind} />
                                                            </div>
                                                            <strong>{count}</strong>
                                                        </article>
                                                    );
                                                },
                                            )}
                                        </section>
                                        <div className="gc-teacher-dashboard-grid">
                                            <section className="gc-teacher-dashboard-panel gc-admin-panel">
                                                <header>
                                                    <h2>Aktivitas terbaru</h2>
                                                    <button type="button" onClick={() => nav('admin-activity')}>
                                                        Lihat semua
                                                    </button>
                                                </header>
                                                {adminActivities.length ? (
                                                    <div className="gc-admin-activity-list">
                                                        {adminActivities.slice(0, 5).map((activity, index) => (
                                                            <AdminActivityEntry
                                                                key={`${activity.activity_type}-${activity.name}-${activity.course}-${activity.activity_time}-${index}`}
                                                                activity={activity}
                                                            />
                                                        ))}
                                                    </div>
                                                ) : (
                                                    <p className="gc-muted">Belum ada aktivitas.</p>
                                                )}
                                            </section>
                                            <section className="gc-teacher-dashboard-panel gc-admin-panel">
                                                <header>
                                                    <h2>Pendaftaran terbaru</h2>
                                                    <button type="button" onClick={() => nav('admin-enrollments')}>
                                                        Lihat semua
                                                    </button>
                                                </header>
                                                {adminEnrollments.length ? (
                                                    <div className="gc-teacher-course-list">
                                                        {adminEnrollments.slice(0, 5).map((item, index) => (
                                                            <article
                                                                key={`${item.student}-${item.course}-${item.purchase_date}-${index}`}
                                                            >
                                                                <div>
                                                                    <strong>{item.student}</strong>
                                                                    <small>{item.course}</small>
                                                                </div>
                                                                <span>{formatDate(item.purchase_date)}</span>
                                                            </article>
                                                        ))}
                                                    </div>
                                                ) : (
                                                    <p className="gc-muted">Belum ada pendaftaran.</p>
                                                )}
                                            </section>
                                        </div>
                                    </>
                                )}
                                {page === 'admin-courses' &&
                                    dashboard &&
                                    'courses' in dashboard &&
                                    Array.isArray(dashboard.courses) && (
                                        <CourseEditor
                                            role="admin"
                                            courses={dashboard.courses as CourseRecord[]}
                                            onDone={() => {
                                                reloadDashboard();
                                                setNotice('Perubahan kursus tersimpan.');
                                            }}
                                        />
                                    )}
                                {page === 'admin-enrollments' && dashboard && 'enrollments' in dashboard && (
                                    <section className="gc-teacher-page-panel gc-admin-table-panel">
                                        <header className="gc-teacher-section-heading">
                                            <h2>Semua pendaftaran</h2>
                                            <span>{adminEnrollments.length} pendaftaran</span>
                                        </header>
                                        {adminEnrollments.length ? (
                                            <div className="gc-roster-table-wrap">
                                                <table className="gc-roster-table">
                                                    <thead>
                                                        <tr>
                                                            <th>Student</th>
                                                            <th>Kursus</th>
                                                            <th>Teacher</th>
                                                            <th>Tanggal daftar</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        {adminEnrollments.map((item, index) => (
                                                            <tr
                                                                key={`${item.student}-${item.course}-${item.purchase_date}-${index}`}
                                                            >
                                                                <td>{item.student}</td>
                                                                <td>{item.course}</td>
                                                                <td>{item.teacher ?? '—'}</td>
                                                                <td>{formatDate(item.purchase_date)}</td>
                                                            </tr>
                                                        ))}
                                                    </tbody>
                                                </table>
                                            </div>
                                        ) : (
                                            <p className="gc-muted">Belum ada pendaftaran.</p>
                                        )}
                                    </section>
                                )}
                                {page === 'admin-activity' && dashboard && 'recent_activities' in dashboard && (
                                    <section className="gc-teacher-page-panel gc-admin-table-panel">
                                        <header className="gc-teacher-section-heading">
                                            <h2>Aktivitas terbaru</h2>
                                            <span>
                                                {visibleAdminActivities.length} dari {adminActivities.length}
                                            </span>
                                        </header>
                                        <div
                                            className="gc-admin-activity-toolbar"
                                            role="group"
                                            aria-label="Filter aktivitas"
                                        >
                                            <button
                                                type="button"
                                                className={activityFilter === 'all' ? 'active' : ''}
                                                aria-pressed={activityFilter === 'all'}
                                                onClick={() => setActivityFilter('all')}
                                            >
                                                Semua
                                            </button>
                                            <button
                                                type="button"
                                                className={activityFilter === 'errors' ? 'active error' : 'error'}
                                                aria-pressed={activityFilter === 'errors'}
                                                onClick={() => setActivityFilter('errors')}
                                            >
                                                <i aria-hidden="true" />
                                                Error
                                            </button>
                                        </div>
                                        {visibleAdminActivities.length ? (
                                            <div className="gc-admin-activity-list gc-admin-activity-scroll">
                                                {visibleAdminActivities.map((activity, index) => (
                                                    <AdminActivityEntry
                                                        key={`${activity.activity_type}-${activity.name}-${activity.course}-${activity.activity_time}-${index}`}
                                                        activity={activity}
                                                    />
                                                ))}
                                            </div>
                                        ) : (
                                            <p className="gc-muted">
                                                {activityFilter === 'errors'
                                                    ? 'Tidak ada error di aktivitas terbaru.'
                                                    : 'Belum ada aktivitas.'}
                                            </p>
                                        )}
                                    </section>
                                )}
                                {dashboard && 'error' in dashboard && (
                                    <p className="gc-muted" role="status">
                                        {String(dashboard.error)}
                                    </p>
                                )}
                                {!dashboard && <p className="gc-muted">Memuat data admin…</p>}
                            </div>
                        </div>
                    </main>
                )}

                {managingCourseId !== null && user && (user.role === 'teacher' || user.role === 'admin') && (
                    <div
                        className="gc-form-overlay gc-lesson-manager-overlay"
                        onClick={() => setManagingCourseId(null)}
                    >
                        <section
                            className="gc-course-dialog gc-lesson-manager-dialog"
                            role="dialog"
                            aria-modal="true"
                            aria-label={`Kelola materi ${teacherCourses.find((course) => course.id === managingCourseId)?.title ?? 'kursus'}`}
                            onClick={(event) => event.stopPropagation()}
                        >
                            <header>
                                <div className="gc-lesson-dialog-heading">
                                    <h2>Kelola materi</h2>
                                    <p>
                                        {teacherCourses.find((course) => course.id === managingCourseId)?.title ??
                                            'Kursus'}
                                    </p>
                                </div>
                                <button
                                    type="button"
                                    aria-label="Tutup pengelolaan materi"
                                    onClick={() => setManagingCourseId(null)}
                                >
                                    ×
                                </button>
                            </header>
                            {managerLoading ? (
                                <p className="gc-muted">Memuat daftar materi…</p>
                            ) : managerError ? (
                                <div className="gc-reader-empty">
                                    <p>{managerError}</p>
                                    <button
                                        className="gc-primary"
                                        onClick={() => void loadManagerCourse(managingCourseId)}
                                    >
                                        Coba lagi
                                    </button>
                                </div>
                            ) : (
                                <LessonManager
                                    key={managingCourseId}
                                    courseId={managingCourseId}
                                    lessons={managerLessons}
                                    onDone={() => {
                                        void loadManagerCourse(managingCourseId);
                                        reloadDashboard();
                                        setNotice('Materi tersimpan.');
                                    }}
                                />
                            )}
                        </section>
                    </div>
                )}

                {page === 'detail' && selected?.id && user && selected.can_manage && (
                    <main className="gc-manage-wrap">
                        <LessonManager
                            courseId={selected.id}
                            lessons={detailLessons}
                            onDone={() => {
                                reloadLessons();
                                setNotice('Materi tersimpan.');
                            }}
                        />
                    </main>
                )}

                <footer className="gc-footer">
                    <span>GRAMCOURSE</span>
                    <span>Kursus digital dengan materi video dan harga yang jelas.</span>
                </footer>
                {notice && (
                    <div className="gc-notice" role="status">
                        <span>{notice}</span>
                        <button onClick={() => setNotice('')}>×</button>
                    </div>
                )}
                <span className="gc-dev-note" aria-hidden="true">
                    UI preview · Laravel Rust {laravelVersion}
                </span>
            </div>
            {checkoutOpen && selected && selected.id && (
                <div className="gc-overlay" onClick={() => !enrollmentForm.processing && setCheckoutOpen(false)}>
                    <section
                        className="gc-checkout-dialog"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="gc-checkout-title"
                        onClick={(event) => event.stopPropagation()}
                    >
                        <button
                            className="gc-close"
                            aria-label="Tutup konfirmasi"
                            onClick={() => setCheckoutOpen(false)}
                        >
                            ×
                        </button>
                        <span className="gc-detail-kicker">PEMBELIAN SIMULASI</span>
                        <h2 id="gc-checkout-title">Konfirmasi Kursus</h2>
                        <div className="gc-checkout-summary">
                            <strong>{selected.title}</strong>
                            <span>Instruktur: {selected.teacher}</span>
                            <b>
                                Total <span>{money(selected.price)}</span>
                            </b>
                        </div>
                        <fieldset className="gc-payment-options">
                            <legend>Pilih metode pembayaran</legend>
                            {[
                                ['transfer', 'Transfer bank'],
                                ['ewallet', 'E-wallet'],
                                ['qris', 'QRIS'],
                                ['va', 'Virtual account'],
                            ].map(([value, label]) => (
                                <label key={value}>
                                    <input
                                        type="radio"
                                        name="payment-method"
                                        value={value}
                                        checked={paymentMethod === value}
                                        onChange={() => setPaymentMethod(value)}
                                    />
                                    {label}
                                </label>
                            ))}
                        </fieldset>
                        <label className="gc-terms">
                            <input
                                type="checkbox"
                                checked={termsAccepted}
                                onChange={(event) => setTermsAccepted(event.target.checked)}
                            />
                            Saya memahami pembayaran ini hanya simulasi untuk demo.
                        </label>
                        <p className="gc-muted">Tidak ada transaksi uang atau pembayaran gateway yang diproses.</p>
                        <button
                            className="gc-primary"
                            disabled={!paymentMethod || !termsAccepted || enrollmentForm.processing}
                            onClick={() => {
                                enrollmentForm.setData({ course_id: selected.id!, payment_method: paymentMethod });
                                enrollmentForm.post('/api/enrollments', {
                                    onSuccess: () => {
                                        const now = new Date();
                                        const code = `TRX-${now.getTime()}`;
                                        setEnrolledIds((ids) => [...new Set([...ids, selected.id!])]);
                                        setReceipt({
                                            code,
                                            date: now.toLocaleString('id-ID'),
                                            method: paymentMethod,
                                            course: selected,
                                        });
                                        setCheckoutOpen(false);
                                        reloadLessons();
                                    },
                                    onError: () =>
                                        setNotice('Pembelian gagal diproses. Pastikan kamu login sebagai student.'),
                                });
                            }}
                        >
                            {enrollmentForm.processing ? 'Memproses…' : 'Konfirmasi pembelian'}
                        </button>
                    </section>
                </div>
            )}
            {receipt && (
                <div className="gc-overlay gc-receipt-overlay">
                    <section
                        className="gc-receipt-dialog"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="gc-receipt-title"
                    >
                        <span className="gc-receipt-mark">✓</span>
                        <span className="gc-detail-kicker">PEMBAYARAN SIMULASI BERHASIL</span>
                        <h2 id="gc-receipt-title">Struk Pembelian</h2>
                        <dl>
                            <dt>No. transaksi</dt>
                            <dd>{receipt.code}</dd>
                            <dt>Tanggal</dt>
                            <dd>{receipt.date}</dd>
                            <dt>Status</dt>
                            <dd>Lunas · Simulasi</dd>
                            <dt>Kursus</dt>
                            <dd>{receipt.course.title}</dd>
                            <dt>Instruktur</dt>
                            <dd>{receipt.course.teacher}</dd>
                            <dt>Metode</dt>
                            <dd>
                                {
                                    {
                                        transfer: 'Transfer bank',
                                        ewallet: 'E-wallet',
                                        qris: 'QRIS',
                                        va: 'Virtual account',
                                    }[receipt.method]
                                }
                            </dd>
                            <dt>Total</dt>
                            <dd>{money(receipt.course.price)}</dd>
                        </dl>
                        <p className="gc-muted">Struk ini hanya bukti simulasi dan bukan bukti pembayaran nyata.</p>
                        <div className="gc-receipt-actions gc-no-print">
                            <button onClick={() => window.print()}>Cetak struk</button>
                            <button
                                className="gc-primary"
                                onClick={() => {
                                    setReceipt(null);
                                    setPage('reader');
                                    reloadLessons();
                                }}
                            >
                                Mulai belajar
                            </button>
                        </div>
                        <button className="gc-receipt-close gc-no-print" onClick={() => setReceipt(null)}>
                            Tutup
                        </button>
                    </section>
                </div>
            )}
            {loginOpen && (
                <div className="gc-overlay" onClick={() => setLoginOpen(false)}>
                    <section
                        className="gc-auth"
                        role="dialog"
                        aria-modal="true"
                        aria-label={authMode === 'login' ? 'Login' : 'Pendaftaran'}
                        onClick={(event) => event.stopPropagation()}
                    >
                        <button
                            className="gc-close"
                            type="button"
                            aria-label="Tutup dialog"
                            onClick={() => setLoginOpen(false)}
                        >
                            ×
                        </button>
                        <h2>{authMode === 'login' ? 'Masuk' : 'Buat akun'}</h2>
                        {authMode === 'login' && (
                            <div className="gc-demo-login">
                                <div className="gc-demo-login-heading">
                                    <h3>Coba akun demo</h3>
                                    <span>Pilih ruang</span>
                                </div>
                                <div className="gc-demo-login-options">
                                    {[
                                        {
                                            username: 'demo_student',
                                            role: 'Student',
                                            detail: 'Kursus dan materi belajar',
                                        },
                                        {
                                            username: 'demo_teacher',
                                            role: 'Teacher',
                                            detail: 'Kursus dan materi kelas',
                                        },
                                    ].map((account) => (
                                        <button
                                            key={account.username}
                                            type="button"
                                            className={
                                                auth.data.username === account.username ? 'is-selected' : undefined
                                            }
                                            aria-pressed={auth.data.username === account.username}
                                            onClick={() => {
                                                auth.clearErrors();
                                                auth.setData('username', account.username);
                                                auth.setData('password', 'CourseDemo123!');
                                            }}
                                        >
                                            <span className="gc-demo-avatar" aria-hidden="true">
                                                {account.role[0]}
                                            </span>
                                            <span className="gc-demo-option-copy">
                                                <strong>{account.role}</strong>
                                                <small>{account.detail}</small>
                                            </span>
                                            <span className="gc-demo-check" aria-hidden="true">
                                                {auth.data.username === account.username ? '✓' : '→'}
                                            </span>
                                        </button>
                                    ))}
                                </div>
                            </div>
                        )}
                        <form
                            onSubmit={(event) => {
                                event.preventDefault();
                                auth.clearErrors();
                                auth.post(authMode === 'login' ? '/login' : '/register', {
                                    onSuccess: async () => {
                                        setLoginOpen(false);
                                        const response = await fetch('/api/me');
                                        const data = await response.json();
                                        const currentUser = data.user ?? null;
                                        setUser(currentUser);
                                        if (currentUser?.role === 'teacher' || currentUser?.role === 'admin')
                                            nav('dashboard');
                                    },
                                    onError: (errors) => setNotice(Object.values(errors).join(' ')),
                                });
                            }}
                        >
                            <label className="gc-auth-field">
                                <span>Username</span>
                                <input
                                    value={auth.data.username}
                                    onChange={(event) => auth.setData('username', event.target.value)}
                                    placeholder="Masukkan username"
                                    autoComplete="username"
                                    required
                                />
                            </label>
                            {auth.errors.username && <small className="gc-auth-error">{auth.errors.username}</small>}
                            <label className="gc-auth-field">
                                <span>Password</span>
                                <input
                                    value={auth.data.password}
                                    onChange={(event) => auth.setData('password', event.target.value)}
                                    type="password"
                                    placeholder="Masukkan password"
                                    autoComplete={authMode === 'login' ? 'current-password' : 'new-password'}
                                    required
                                />
                            </label>
                            {auth.errors.password && <small className="gc-auth-error">{auth.errors.password}</small>}
                            {authMode === 'register' && (
                                <select
                                    value={auth.data.role}
                                    onChange={(event) => auth.setData('role', event.target.value)}
                                >
                                    <option value="student">Student</option>
                                    <option value="teacher">Teacher</option>
                                </select>
                            )}
                            {auth.errors.role && <small className="gc-auth-error">{auth.errors.role}</small>}
                            <button className="gc-primary" type="submit" disabled={auth.processing}>
                                {auth.processing ? 'Memproses…' : authMode === 'login' ? 'Login' : 'Daftar'}
                            </button>
                        </form>
                        <p>
                            {authMode === 'login' ? 'Belum punya akun?' : 'Sudah punya akun?'}{' '}
                            <button
                                onClick={() => {
                                    setAuthMode(authMode === 'login' ? 'register' : 'login');
                                    auth.clearErrors();
                                }}
                            >
                                {authMode === 'login' ? 'Sign up' : 'Login'}
                            </button>
                        </p>
                    </section>
                </div>
            )}
        </>
    );
}

function CourseEditor({
    role,
    courses,
    onDone,
}: {
    role: UserSummary['role'];
    courses: CourseRecord[];
    onDone: () => void;
}) {
    const [editingId, setEditingId] = useState<number | null>(null);
    const [formOpen, setFormOpen] = useState(false);
    const [teachers, setTeachers] = useState<Array<{ id: number; username: string }>>([]);
    const form = useForm({
        title: '',
        thumbnail: '',
        description: '',
        price: 0,
        rating: 5,
        tags: '',
        teacher_id: null as number | null,
    });
    const selectedTags = parseTags(form.data.tags);
    const toggleTag = (tag: string) => {
        const next = selectedTags.includes(tag) ? selectedTags.filter((item) => item !== tag) : [...selectedTags, tag];
        form.setData('tags', JSON.stringify(next));
    };
    useEffect(() => {
        if (role !== 'admin') return;
        fetch('/api/teachers')
            .then((response) => response.json())
            .then((data) => setTeachers(data.data ?? []))
            .catch(() => setTeachers([]));
    }, [role]);
    const edit = async (id: number) => {
        const response = await fetch(`/api/courses/${id}`);
        if (!response.ok) return;
        const course = await response.json();
        setEditingId(id);
        form.setData({
            title: course.title,
            thumbnail: course.thumbnail,
            description: course.description,
            price: course.price,
            rating: course.rating,
            tags: course.tags ?? '',
            teacher_id: course.teacher_id ?? null,
        });
        form.clearErrors();
        setFormOpen(true);
    };
    const closeForm = () => {
        if (form.processing) return;
        setFormOpen(false);
        setEditingId(null);
        form.reset();
        form.clearErrors();
    };
    return (
        <>
            <section className={`gc-crud-panel ${role === 'teacher' ? 'gc-teacher-course-management' : ''}`}>
                <div className="gc-crud-heading">
                    {role === 'teacher' ? (
                        <span className="gc-teacher-course-count">{courses.length} kursus</span>
                    ) : (
                        <h2>Kelola kursus</h2>
                    )}
                    <button
                        className="gc-primary"
                        type="button"
                        onClick={() => {
                            setEditingId(null);
                            form.reset();
                            form.clearErrors();
                            setFormOpen(true);
                        }}
                    >
                        Tambah kursus
                    </button>
                </div>
                {role === 'teacher' ? (
                    <div className="gc-teacher-managed-courses">
                        {courses.length ? (
                            courses.map((course) => {
                                const tags = parseTags(course.tags);
                                const rating = Number(course.rating);
                                return (
                                    <article key={course.id}>
                                        <div className="gc-teacher-managed-course-cover">
                                            <CourseCover
                                                course={{ image: course.thumbnail, title: course.title, tags }}
                                                width={760}
                                            />
                                        </div>
                                        <div className="gc-teacher-managed-course-body">
                                            <div className="gc-teacher-managed-course-copy">
                                                <h3>{course.title}</h3>
                                                <p>{course.description || 'Belum ada deskripsi kursus.'}</p>
                                                <div className="gc-teacher-course-tags">
                                                    {tags.map((tag) => (
                                                        <span className={`gc-tag ${tag}`} key={tag}>
                                                            <TechIcon name={tag} />
                                                            {tag.toUpperCase()}
                                                        </span>
                                                    ))}
                                                </div>
                                            </div>
                                            <footer className="gc-teacher-managed-course-footer">
                                                <div className="gc-teacher-managed-course-meta">
                                                    <strong>{money(course.price)}</strong>
                                                    <span>
                                                        {Number.isFinite(rating)
                                                            ? `Rating ${rating.toFixed(1)}`
                                                            : 'Belum ada rating'}
                                                    </span>
                                                </div>
                                                <div className="gc-teacher-managed-course-actions">
                                                    <button type="button" onClick={() => void edit(course.id)}>
                                                        Edit kursus
                                                    </button>
                                                    <button
                                                        type="button"
                                                        className="danger"
                                                        onClick={() => {
                                                            if (window.confirm(`Hapus kursus “${course.title}”?`))
                                                                router.delete(`/api/courses/${course.id}`, {
                                                                    onSuccess: onDone,
                                                                });
                                                        }}
                                                    >
                                                        Hapus
                                                    </button>
                                                </div>
                                            </footer>
                                        </div>
                                    </article>
                                );
                            })
                        ) : (
                            <div className="gc-teacher-empty">
                                <h2>Belum ada kursus</h2>
                                <p>Buat kursus pertama, lalu tambahkan topik dan materi video.</p>
                                <button
                                    className="gc-primary"
                                    onClick={() => {
                                        setEditingId(null);
                                        form.reset();
                                        form.clearErrors();
                                        setFormOpen(true);
                                    }}
                                >
                                    Buat kursus
                                </button>
                            </div>
                        )}
                    </div>
                ) : (
                    <div className="gc-crud-list">
                        {courses.length ? (
                            courses.map((course) => (
                                <div key={course.id}>
                                    <span>{course.title}</span>
                                    <button onClick={() => void edit(course.id)}>Edit</button>
                                    <button
                                        className="danger"
                                        onClick={() => {
                                            if (window.confirm(`Hapus course “${course.title}”?`))
                                                router.delete(`/api/courses/${course.id}`, { onSuccess: onDone });
                                        }}
                                    >
                                        Hapus
                                    </button>
                                </div>
                            ))
                        ) : (
                            <p className="gc-muted">
                                Belum ada kursus. Tambahkan kelas pertamamu untuk mulai mengelola materi.
                            </p>
                        )}
                    </div>
                )}
            </section>
            {formOpen && (
                <div className="gc-form-overlay" onClick={closeForm}>
                    <section
                        className="gc-course-dialog"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="gc-course-form-title"
                        onClick={(event) => event.stopPropagation()}
                    >
                        <header>
                            <h2 id="gc-course-form-title">{editingId ? 'Edit kursus' : 'Buat kursus'}</h2>
                            <button type="button" aria-label="Tutup form" onClick={closeForm}>
                                ×
                            </button>
                        </header>
                        <form
                            className="gc-crud-form"
                            onSubmit={(event) => {
                                event.preventDefault();
                                form.submit(
                                    editingId ? 'put' : 'post',
                                    editingId ? `/api/courses/${editingId}` : '/api/courses',
                                    {
                                        onSuccess: () => {
                                            setFormOpen(false);
                                            setEditingId(null);
                                            form.reset();
                                            onDone();
                                        },
                                    },
                                );
                            }}
                        >
                            <input
                                required
                                placeholder="Judul kursus"
                                value={form.data.title}
                                onChange={(event) => form.setData('title', event.target.value)}
                            />
                            <input
                                required
                                placeholder="URL sampul kursus"
                                value={form.data.thumbnail}
                                onChange={(event) => form.setData('thumbnail', event.target.value)}
                            />
                            <textarea
                                required
                                placeholder="Deskripsi kursus"
                                value={form.data.description}
                                onChange={(event) => form.setData('description', event.target.value)}
                            />
                            {role === 'admin' && (
                                <select
                                    required
                                    value={form.data.teacher_id ?? ''}
                                    onChange={(event) =>
                                        form.setData(
                                            'teacher_id',
                                            event.target.value ? Number(event.target.value) : null,
                                        )
                                    }
                                >
                                    <option value="">Pilih pengajar</option>
                                    {teachers.map((teacher) => (
                                        <option key={teacher.id} value={teacher.id}>
                                            {teacher.username}
                                        </option>
                                    ))}
                                </select>
                            )}
                            <div className="gc-crud-row">
                                <label>
                                    Harga
                                    <input
                                        type="number"
                                        min="0"
                                        required
                                        value={form.data.price}
                                        onChange={(event) => form.setData('price', Number(event.target.value))}
                                    />
                                </label>
                                <label>
                                    Rating
                                    <input
                                        type="number"
                                        min="1"
                                        max="5"
                                        step="0.1"
                                        required
                                        value={form.data.rating}
                                        onChange={(event) => form.setData('rating', Number(event.target.value))}
                                    />
                                </label>
                            </div>
                            <fieldset className="gc-tag-picker">
                                <legend>Topik yang dibahas</legend>
                                <p>Pilih semua bidang yang sesuai. Topik ini akan tampil di kartu kursus.</p>
                                <div>
                                    {courseTags.map((item) => (
                                        <button
                                            type="button"
                                            key={item}
                                            aria-pressed={selectedTags.includes(item)}
                                            className={`gc-tag ${item} ${selectedTags.includes(item) ? 'selected' : ''}`}
                                            onClick={() => toggleTag(item)}
                                        >
                                            <TechIcon name={item} />
                                            {item.toUpperCase()}
                                        </button>
                                    ))}
                                </div>
                            </fieldset>
                            <div className="gc-crud-actions">
                                <button className="gc-primary" disabled={form.processing}>
                                    {form.processing ? 'Menyimpan…' : editingId ? 'Simpan perubahan' : 'Tambah kursus'}
                                </button>
                                <button type="button" onClick={closeForm} disabled={form.processing}>
                                    Batal
                                </button>
                            </div>
                            {Object.values(form.errors).map((error) => (
                                <small className="gc-auth-error" key={error}>
                                    {error}
                                </small>
                            ))}
                        </form>
                    </section>
                </div>
            )}
        </>
    );
}

function LessonManager({
    courseId,
    lessons,
    onDone,
}: {
    courseId: number;
    lessons: Array<{ id: number; title: string; description: string; material: string; video_url?: string | null }>;
    onDone: () => void;
}) {
    const [editingId, setEditingId] = useState<number | null>(null);
    const lesson = useForm({
        course_id: courseId,
        title: '',
        description: '',
        material: '',
        video_url: '',
        order: lessons.length + 1,
    });
    return (
        <section className="gc-lesson-editor">
            <form
                className="gc-lesson-form"
                noValidate
                onSubmit={(event) => {
                    event.preventDefault();
                    const errors: Record<string, string> = {};
                    if (!lesson.data.title.trim()) errors.title = 'Isi judul materi.';
                    if (!lesson.data.description.trim()) errors.description = 'Isi deskripsi singkat.';
                    if (!lesson.data.material.trim()) errors.material = 'Isi materi sebelum menyimpan.';
                    lesson.clearErrors();
                    if (Object.keys(errors).length) {
                        lesson.setError(errors);
                        return;
                    }
                    lesson.setData('course_id', courseId);
                    lesson.submit(
                        editingId ? 'put' : 'post',
                        editingId ? `/api/lessons/${editingId}` : '/api/lessons',
                        {
                            onSuccess: () => {
                                setEditingId(null);
                                lesson.reset('title', 'description', 'material', 'video_url');
                                lesson.setData('order', lessons.length + 2);
                                onDone();
                            },
                        },
                    );
                }}
            >
                <header className="gc-lesson-form-heading">
                    <h3>{editingId ? 'Edit materi' : 'Tambah materi'}</h3>
                    {editingId && (
                        <button
                            type="button"
                            onClick={() => {
                                setEditingId(null);
                                lesson.reset();
                                lesson.clearErrors();
                            }}
                        >
                            Batal edit
                        </button>
                    )}
                </header>
                <div className="gc-lesson-fields">
                    <label>
                        Judul materi
                        <input
                            aria-invalid={Boolean(lesson.errors.title)}
                            placeholder="Contoh: Komponen dan props"
                            value={lesson.data.title}
                            onChange={(event) => {
                                lesson.setData('title', event.target.value);
                                lesson.clearErrors('title');
                            }}
                        />
                        {lesson.errors.title && <small className="gc-lesson-field-error">{lesson.errors.title}</small>}
                    </label>
                    <label>
                        Deskripsi singkat
                        <textarea
                            aria-invalid={Boolean(lesson.errors.description)}
                            placeholder="Apa yang akan dipelajari di bagian ini?"
                            value={lesson.data.description}
                            onChange={(event) => {
                                lesson.setData('description', event.target.value);
                                lesson.clearErrors('description');
                            }}
                        />
                        {lesson.errors.description && (
                            <small className="gc-lesson-field-error">{lesson.errors.description}</small>
                        )}
                    </label>
                    <label>
                        Isi materi
                        <textarea
                            aria-invalid={Boolean(lesson.errors.material)}
                            className="gc-lesson-material-input"
                            placeholder="Tulis penjelasan atau langkah-langkah materi"
                            value={lesson.data.material}
                            onChange={(event) => {
                                lesson.setData('material', event.target.value);
                                lesson.clearErrors('material');
                            }}
                        />
                        {lesson.errors.material && (
                            <small className="gc-lesson-field-error">{lesson.errors.material}</small>
                        )}
                    </label>
                    <label>
                        <span className="gc-lesson-label-text">
                            URL video <small>Opsional</small>
                        </span>
                        <input
                            type="url"
                            placeholder="https://…"
                            value={lesson.data.video_url}
                            onChange={(event) => lesson.setData('video_url', event.target.value)}
                        />
                    </label>
                </div>
                <div className="gc-lesson-form-footer">
                    <small>{lessons.length} materi di kursus ini</small>
                    <button className="gc-primary" disabled={lesson.processing}>
                        {lesson.processing ? 'Menyimpan…' : editingId ? 'Simpan perubahan' : 'Tambah materi'}
                    </button>
                </div>
                {Object.values(lesson.errors).map((error) => (
                    <small className="gc-auth-error" key={error}>
                        {error}
                    </small>
                ))}
            </form>
            <section className="gc-lesson-existing">
                <header>
                    <h3>Materi kursus</h3>
                    <span>{lessons.length}</span>
                </header>
                {lessons.length ? (
                    <ol>
                        {lessons.map((item, index) => (
                            <li key={item.id}>
                                <span className="gc-lesson-order">{String(index + 1).padStart(2, '0')}</span>
                                <strong>{item.title}</strong>
                                <div>
                                    <button
                                        type="button"
                                        onClick={() => {
                                            setEditingId(item.id);
                                            lesson.setData({
                                                course_id: courseId,
                                                title: item.title,
                                                description: item.description,
                                                material: item.material,
                                                video_url: item.video_url ?? '',
                                                order: index + 1,
                                            });
                                        }}
                                    >
                                        Edit
                                    </button>
                                    <button
                                        type="button"
                                        className="danger"
                                        onClick={() => {
                                            if (window.confirm(`Hapus materi “${item.title}”?`))
                                                router.delete(`/api/lessons/${item.id}`, { onSuccess: onDone });
                                        }}
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </li>
                        ))}
                    </ol>
                ) : (
                    <p>Belum ada materi. Tambahkan materi pertama dari form di atas.</p>
                )}
            </section>
        </section>
    );
}
