import gsap from 'gsap'
import ScrollTrigger from 'gsap/ScrollTrigger'
gsap.registerPlugin(ScrollTrigger)

document.addEventListener('DOMContentLoaded', () => {
    // Detect Touch Screen Devices
    const isTouchDevice = 'ontouchstart' in window || navigator.maxTouchPoints > 0

    // Preloader Dismiss
    const preloader = document.getElementById('preloader')
    const hidePreloader = () => {
        if (!preloader || preloader.style.display === 'none') return
        gsap.to(preloader, { 
            opacity: 0, 
            duration: 0.8, 
            ease: 'power3.out', 
            onComplete: () => preloader.style.display = 'none' 
        })
    }
    window.addEventListener('load', hidePreloader)
    setTimeout(hidePreloader, 1500)

    // Interactive Particles Background (Optimized)
    const canvas = document.getElementById('particles')
    if (canvas) {
        const ctx = canvas.getContext('2d')
        let pts = [], mx = -1, my = -1
        
        const resize = () => {
            const p = canvas.offsetParent
            if (!p) return
            canvas.width = p.offsetWidth
            canvas.height = p.offsetHeight
        }
        resize()
        window.addEventListener('resize', resize)
        
        window.addEventListener('mousemove', e => {
            const r = canvas.getBoundingClientRect()
            mx = e.clientX - r.left
            my = e.clientY - r.top
        })

        class P {
            constructor() { 
                this.r()
                this.y = Math.random() * canvas.height 
            }
            r() { 
                this.x = Math.random() * canvas.width
                this.y = -10
                this.s = Math.random() * 1.1 + 0.3
                this.sp = Math.random() * 0.2 + 0.08
                this.o = Math.random() * 0.15 + 0.05
                this.vx = (Math.random() - 0.5) * 0.1
            }
            u() {
                this.y += this.sp
                if (mx > 0) { 
                    const dx = this.x - mx
                    const dy = this.y - my
                    const d = Math.sqrt(dx * dx + dy * dy)
                    if (d < 150) { 
                        this.x += (dx / d) * 0.5
                        this.y += (dy / d) * 0.5 
                    } 
                }
                this.x += this.vx
                if (this.y > canvas.height + 10 || this.x < -10 || this.x > canvas.width + 10) this.r()
            }
            d() { 
                ctx.fillStyle = `rgba(212,175,55,${this.o})`
                ctx.beginPath()
                ctx.arc(this.x, this.y, this.s, 0, Math.PI * 2)
                ctx.fill() 
            }
        }
        for (let i = 0; i < 40; i++) pts.push(new P());
        
        (function loop() { 
            ctx.clearRect(0, 0, canvas.width, canvas.height)
            pts.forEach(p => { 
                p.u()
                p.d() 
            })
            requestAnimationFrame(loop) 
        })()
    }

    // Dynamic Typing
    const typing = document.getElementById('typing')
    if (typing) {
        const phrases = [
            'Software Architect & Web Developer',
            'Cyber Security Researcher & Bug Hunter',
            'Laravel Expert & Laravel Developer',
            'Full-Stack Developer & Problem Solver'
        ]
        let pi = 0, ci = 0, del = false
        const tick = () => {
            const cur = phrases[pi]
            typing.textContent = cur.substring(0, del ? ci - 1 : ci + 1)
            ci = del ? ci - 1 : ci + 1
            const spd = del ? 20 : 50
            if (!del && ci === cur.length) { 
                setTimeout(tick, 2200)
                del = true
                return 
            }
            if (del && ci === 0) { 
                del = false
                pi = (pi + 1) % phrases.length
                setTimeout(tick, 300)
                return 
            }
            setTimeout(tick, spd)
        }
        setTimeout(tick, 1000)
    }

    // Interactive Hero Mouse Parallax (Desktop Only)
    if (!isTouchDevice) {
        const heroSection = document.querySelector('section')
        const avatar = document.querySelector('.hero-avatar-wrapper')
        const textCol = document.querySelector('.md\\:col-span-7')
        
        if (heroSection && avatar && textCol) {
            heroSection.addEventListener('mousemove', (e) => {
                const cx = window.innerWidth / 2
                const cy = window.innerHeight / 2
                const dx = (e.clientX - cx) / cx
                const dy = (e.clientY - cy) / cy
                
                gsap.to(avatar, {
                    x: dx * 18,
                    y: dy * 18,
                    rotationY: dx * 10,
                    rotationX: -dy * 10,
                    duration: 0.8,
                    ease: 'power2.out'
                })
                
                gsap.to(textCol, {
                    x: -dx * 8,
                    y: -dy * 8,
                    duration: 0.8,
                    ease: 'power2.out'
                })
            })
            
            heroSection.addEventListener('mouseleave', () => {
                gsap.to([avatar, textCol], {
                    x: 0,
                    y: 0,
                    rotationX: 0,
                    rotationY: 0,
                    duration: 1.2,
                    ease: 'power3.out'
                })
            })
        }
    }

    // 3D Card Tilt with Pointer Lighting (Desktop Only)
    if (!isTouchDevice) {
        document.querySelectorAll('.tilt').forEach(c => {
            if (!c.querySelector('.tilt-glow')) {
                const glow = document.createElement('div')
                glow.className = 'tilt-glow'
                c.appendChild(glow)
            }

            c.addEventListener('mousemove', e => {
                const r = c.getBoundingClientRect()
                const x = e.clientX - r.left
                const y = e.clientY - r.top
                const xc = r.width / 2
                const yc = r.height / 2
                const rotateX = ((y - yc) / yc) * -5
                const rotateY = ((x - xc) / xc) * 5
                
                c.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`
                c.style.setProperty('--x', `${(x / r.width) * 100}%`)
                c.style.setProperty('--y', `${(y / r.height) * 100}%`)
            })
            
            c.addEventListener('mouseleave', () => {
                c.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)'
            })
        })
    }

    // GSAP Cinematic Entrances
    gsap.timeline({ defaults: { ease: 'power4.out' } })
        .from('.hero-avatar-wrapper', { opacity: 0, scale: 0.7, duration: 1.5, ease: 'power3.out' }, 0.2)
        .from('.md\\:col-span-7 > *', { opacity: 0, y: 40, duration: 1.2, stagger: 0.1 }, 0.4)

    // Section reveal ScrollTrigger
    document.querySelectorAll('.reveal').forEach(s => {
        gsap.from(s, { 
            scrollTrigger: { 
                trigger: s, 
                start: 'top 85%' 
            }, 
            opacity: 0, 
            y: 50, 
            duration: 1.2, 
            ease: 'power3.out' 
        })
    })

    // Timeline Nodes Entry Animation
    const timelineItems = document.querySelectorAll('.timeline-item')
    if (timelineItems.length) {
        gsap.from(timelineItems, {
            scrollTrigger: {
                trigger: '.timeline-container',
                start: 'top 85%'
            },
            opacity: 0,
            x: -30,
            duration: 1.0,
            stagger: 0.15,
            ease: 'power3.out'
        })
    }

    // Dynamic Skill Bars Fill (triggered per category card for synchronized visual entrance)
    document.querySelectorAll('.skills-card').forEach(card => {
        const fills = card.querySelectorAll('.skill-fill')
        const nums = card.querySelectorAll('.skill-num')
        
        ScrollTrigger.create({
            trigger: card,
            start: 'top 90%',
            onEnter: () => {
                fills.forEach(b => {
                    const w = b.getAttribute('data-width')
                    gsap.to(b, { width: w + '%', duration: 1.5, ease: 'power3.out' })
                })
                nums.forEach(pct => {
                    const target = +pct.getAttribute('data-target')
                    gsap.to({ v: 0 }, {
                        v: target,
                        duration: 1.5,
                        ease: 'power3.out',
                        onUpdate: function () {
                            pct.textContent = Math.round(this.targets()[0].v) + '%'
                        }
                    })
                })
            }
        })
    })

    // Numbers Counters
    document.querySelectorAll('.counter').forEach(el => {
        gsap.to({ v: 0 }, { 
            v: +el.getAttribute('data-target'), 
            duration: 2.0, 
            ease: 'power2.out', 
            scrollTrigger: { 
                trigger: el, 
                start: 'top 90%' 
            }, 
            onUpdate: function () { 
                el.textContent = Math.round(this.targets()[0].v) 
            } 
        })
    })

    // Scroll Handler (Back to Top Display)
    const btt = document.getElementById('btt')
    window.addEventListener('scroll', () => {
        const sy = window.scrollY
        if (btt) {
            const visible = sy > 500
            btt.classList.toggle('opacity-0', !visible)
            btt.classList.toggle('pointer-events-none', !visible)
            btt.classList.toggle('opacity-100', visible)
        }
    })
})
