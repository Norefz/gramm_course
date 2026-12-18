import { Head } from '@inertiajs/react';
import { useMemo, useState } from 'react';

interface Props { laravelVersion: string }
type Course = { title: string; description: string; teacher: string; category: string; price: number; rating: string; image: string; tags: string[] };

const courses: Course[] = [
    { title: 'UI/UX Design untuk Pemula', description: 'Pelajari dasar desain antarmuka dan pengalaman pengguna.', teacher: 'Sarah', category: 'ui/ux', price: 189000, rating: '4.9', image: 'photo-1586717791821-3f44a563fa4c', tags: ['figma', 'design'] },
    { title: 'Web Development dengan React', description: 'Bangun antarmuka web interaktif dengan React.', teacher: 'Rizky', category: 'react', price: 249000, rating: '4.8', image: 'photo-1633356122544-f134324a6cee', tags: ['react', 'js'] },
    { title: 'Belajar HTML, CSS, dan JavaScript', description: 'Mulai membuat website dari dasar sampai siap dipublikasikan.', teacher: 'Budi', category: 'web', price: 159000, rating: '4.9', image: 'photo-1498050108023-c5249f4df085', tags: ['html', 'css', 'js'] },
    { title: 'Data Analytics dengan SQL', description: 'Gunakan SQL untuk membaca dan mengolah data.', teacher: 'Dimas', category: 'data', price: 179000, rating: '4.7', image: 'photo-1551288049-bebda4e38f71', tags: ['sql', 'data'] },
];
const money = (price: number) => `Rp ${new Intl.NumberFormat('id-ID').format(price)}`;

function TechIcon({ name }: { name: string }) {
    const common = { width: 19, height: 19, viewBox: '0 0 24 24', fill: 'none', stroke: 'currentColor', strokeWidth: 1.8, strokeLinecap: 'round' as const, strokeLinejoin: 'round' as const, 'aria-hidden': true as const };
    if (name === 'html' || name === 'css') return <svg {...common}><path d="m5 3 1.3 16L12 21l5.7-2L19 3H5Z" /><path d="M8 7h8l-.4 3H9l.3 3h6l-.4 3-2.9 1-2.8-1-.2-1.5" /></svg>;
    if (name === 'js') return <svg {...common} fill="currentColor" stroke="none"><rect x="3" y="3" width="18" height="18" rx="2" /><text x="6" y="17" fill="#1e293b" stroke="none" fontSize="9" fontWeight="800">JS</text></svg>;
    if (name === 'php') return <svg {...common}><ellipse cx="12" cy="12" rx="10" ry="6" /><text x="5" y="14" fill="currentColor" stroke="none" fontSize="6" fontWeight="800">PHP</text></svg>;
    if (name === 'react') return <svg {...common}><ellipse cx="12" cy="12" rx="10" ry="4" /><ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(60 12 12)" /><ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(120 12 12)" /><circle cx="12" cy="12" r="1.5" fill="currentColor" /></svg>;
    if (name === 'vue') return <svg {...common}><path d="m3 5 9 15 9-15h-5l-4 7-4-7H3Z" /><path d="m8 5 4 7 4-7" /></svg>;
    if (name === 'sql' || name === 'data') return <svg {...common}><ellipse cx="12" cy="5" rx="8" ry="3" /><path d="M4 5v7c0 1.7 3.6 3 8 3s8-1.3 8-3V5M4 12v7c0 1.7 3.6 3 8 3s8-1.3 8-3v-7" /></svg>;
    return <svg {...common}><path d="m12 3 2.6 5.4L20 11l-5.4 2.6L12 19l-2.6-5.4L4 11l5.4-2.6L12 3Z" /><path d="m19 15 .9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15Z" /></svg>;
}

export default function Welcome({ laravelVersion }: Props) {
    const [page, setPage] = useState('home');
    const [tag, setTag] = useState('all');
    const [search, setSearch] = useState('');
    const [selected, setSelected] = useState<Course | null>(null);
    const [loginOpen, setLoginOpen] = useState(false);
    const filtered = useMemo(() => courses.filter((course) => (tag === 'all' || course.tags.includes(tag)) && `${course.title} ${course.description} ${course.tags.join(' ')}`.toLowerCase().includes(search.toLowerCase())), [tag, search]);

    const nav = (target: string) => { setPage(target); window.scrollTo({ top: 0, behavior: 'smooth' }); };

    return <>
        <Head title={page === 'home' ? 'GramCourse | Home' : `${page} | GramCourse`} />
        <div className="gramcourse">
            <header className="gc-navbar"><div className="gc-navbar-inner">
                <button className="gc-logo" onClick={() => nav('home')}>GRAMCOURSE</button>
                <nav className="gc-nav"><button className={page === 'home' ? 'active' : ''} onClick={() => nav('home')}>home</button><button className={page === 'course' || page === 'detail' ? 'active' : ''} onClick={() => nav('course')}>course</button><button className={page === 'about' ? 'active' : ''} onClick={() => nav('about')}>about</button><button className="gc-login" onClick={() => setLoginOpen(true)}>login</button></nav>
            </div></header>

            {page === 'home' && <main className="gc-home">
                <section className="gc-hero"><div className="gc-hero-copy"><h1>Belajar Skill Digital Dengan Cara Lebih Mudah &amp; Terstruktur</h1><p>GramCourse membantu kamu menguasai skill populer seperti Web Development, UI/UX, dan Programming melalui course modern, interaktif, dan mentor berpengalaman.</p><button className="gc-primary" onClick={() => nav('course')}>Mulai Belajar Sekarang</button></div><img className="gc-hero-image" src="https://www.waldenu.edu/media/4752/seo-1154-bs-online-teacher-on-tablet-monit-367694974-1200x675" alt="Pengajar mengajar melalui komputer" /></section>
                <h2 className="gc-section-title">Kenapa GramCourse?</h2><section className="gc-benefits"><article><span className="gc-benefit-icon"><TechIcon name="design" /></span><h3>Materi Terstruktur</h3><p>Course tersusun rapi dari dasar hingga mahir. Cocok buat pemula.</p></article><article><span className="gc-benefit-icon"><TechIcon name="vue" /></span><h3>Belajar Fleksibel</h3><p>Akses materi di mana saja, kapan saja, tanpa batas.</p></article><article><span className="gc-benefit-icon"><TechIcon name="react" /></span><h3>Mentor Berpengalaman</h3><p>Dibimbing langsung oleh pengajar profesional di bidangnya.</p></article></section>
                <section className="gc-testimonials"><h2 className="gc-section-title">Apa Kata Mereka?</h2><div className="gc-testimonial-grid"><article><p>“Belajarnya jelas, step-by-step, dan langsung bisa dipraktekkan. Recommended banget!”</p><strong>Andi, Front-End Developer</strong></article><article><p>“Dari nggak bisa apa-apa sampai bisa bikin website sendiri. Materinya lengkap!”</p><strong>Sarah, Mahasiswa</strong></article><article><p>“UI/UX course-nya sangat membantu. Penjelasannya runtut dan banyak contoh nyata.”</p><strong>Budi, Freelancer</strong></article></div></section>
                <section className="gc-cta"><h2>Mulai Langkah Pertama Menuju Karier Digital 🚀</h2><p>Bergabung dengan ribuan pelajar yang sudah meningkatkan skill mereka lewat course.</p><button onClick={() => nav('course')}>Lihat Semua Course</button></section>
            </main>}

            {page === 'course' && <main className="gc-catalog"><h1>Browser Course</h1><label className="gc-search"><span>⌕</span><input value={search} onChange={(event) => setSearch(event.target.value)} placeholder="search the product" /></label><div className="gc-category-heading"><h2>Categories</h2><button onClick={() => setTag('all')}>all category</button></div><div className="gc-tags">{['html', 'css', 'js', 'php', 'react', 'vue', 'design', 'sql'].map((item) => <button key={item} className={`gc-tag ${item} ${tag === item ? 'selected' : ''}`} onClick={() => setTag(tag === item ? 'all' : item)}><TechIcon name={item} />{item.toUpperCase()}</button>)}</div><h2 className="gc-course-heading">Course</h2><div className="gc-course-grid">{filtered.map((course) => <button className="gc-course-card" key={course.title} onClick={() => { setSelected(course); setPage('detail'); }}><div className="gc-card-image"><img src={`https://images.unsplash.com/${course.image}?auto=format&fit=crop&w=700&q=80`} alt="" /></div><div className="gc-card-content"><div className="gc-card-title-row"><h3>{course.title}</h3><span>★ {course.rating}</span></div><p>{course.description}</p><div className="gc-card-tags">{course.tags.map((item) => <span className={`gc-tag ${item}`} key={item}><TechIcon name={item} />{item.toUpperCase()}</span>)}</div><div className="gc-card-price">{money(course.price)} <small>by {course.teacher}</small></div></div></button>)}</div>{filtered.length === 0 && <p className="gc-empty">Course tidak ditemukan.</p>}</main>}

            {page === 'detail' && selected && <main className="gc-detail"><button className="gc-back" onClick={() => nav('course')}>← Kembali ke course</button><div className="gc-detail-panel"><img src={`https://images.unsplash.com/${selected.image}?auto=format&fit=crop&w=1000&q=85`} alt="" /><div><span className="gc-detail-kicker">GRAMCOURSE · COURSE</span><h1>{selected.title}</h1><p>{selected.description}</p><p>Instruktur: {selected.teacher}</p><strong>{money(selected.price)}</strong><button className="gc-primary" onClick={() => setLoginOpen(true)}>Beli Course</button></div></div></main>}

            {page === 'about' && <main className="gc-about"><section><h1>Tentang GramCourse</h1><p>Membantu kamu belajar skill digital dengan cara yang lebih mudah, modern, dan terstruktur.</p></section><article><h2>Visi Kami</h2><p>GramCourse hadir dengan misi untuk membuat belajar teknologi menjadi lebih accessible, terarah, dan menyenangkan. Kami percaya setiap orang bisa belajar skill digital, asalkan diberikan panduan yang tepat.</p></article><article><h2>Cerita Kami</h2><p>Berawal dari kesulitan banyak orang dalam menemukan course yang jelas, rapi, dan mudah dipahami, GramCourse dibuat untuk memberikan pengalaman belajar terbaik melalui materi terstruktur, contoh nyata, dan mentor profesional.</p></article><h2 className="gc-section-title">Tim Kami</h2><div className="gc-team">{[['Rizal', 'Founder & Lead Instructor', '12'], ['Sarah', 'UI/UX Mentor', '5'], ['Budi', 'Full-Stack Developer', '32']].map(([name, role, image]) => <article key={name}><img src={`https://i.pravatar.cc/150?img=${image}`} alt="" /><h3>{name}</h3><p>{role}</p></article>)}</div></main>}

            <footer className="gc-footer"><span>GRAMCOURSE</span><span>Belajar skill digital dengan cara lebih mudah dan terstruktur.</span></footer>
            <span className="gc-dev-note" aria-hidden="true">UI preview · Laravel Rust {laravelVersion}</span>
        </div>
        {loginOpen && <div className="gc-overlay" onClick={() => setLoginOpen(false)}><section className="gc-auth" role="dialog" aria-modal="true" aria-label="Login" onClick={(event) => event.stopPropagation()}><button className="gc-close" onClick={() => setLoginOpen(false)}>×</button><h2>Login</h2><input placeholder="Username" /><input type="password" placeholder="Password" /><button className="gc-primary" onClick={() => setLoginOpen(false)}>Login</button><p>Belum punya akun? <button onClick={(event) => { event.currentTarget.textContent = 'Form pendaftaran segera tersedia'; }}>Sign up</button></p><small>UI preview. Belum terhubung ke backend.</small></section></div>}
    </>;
}
