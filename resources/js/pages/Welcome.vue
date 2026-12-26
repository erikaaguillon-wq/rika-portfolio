<style src="../../css/erika.css"></style>

<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import { Menu, X } from '@lucide/vue'
import { ref } from 'vue'
import InputError from '@/components/InputError.vue'

export interface ProjectItem {
    id: number
    title: string
    description: string
    category: string
    project_url: string | null
}

const props = withDefaults(
    defineProps<{
        projects?: ProjectItem[]
    }>(),
    {
        projects: () => [],
    }
)

const contactForm = useForm({
    name: '',
    email: '',
    subject: '',
    message: '',
})
const successMessage = ref('')
const mobileMenuOpen = ref(false)

function closeMobileMenu(): void {
    mobileMenuOpen.value = false
}

function submitContact(): void {
    successMessage.value = ''

    contactForm.post('/contact', {
        preserveScroll: true,
        onSuccess: () => {
            contactForm.reset()
            successMessage.value = 'Message sent successfully!'
        },
    })
}
</script>

<template>
    <Head title="Rika - Portfolio" />

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="hidden items-center gap-4 md:flex" aria-label="Main navigation">
            <a href="#about">About</a>
            <a href="#skills">Skills</a>
            <a href="#projects">Projects</a>
            <a href="#contact">Contact</a>
            <Link href="/login" class="login-link">Log in</Link>
        </div>
        <button
            type="button"
            class="inline-flex items-center justify-center rounded-md border border-[#d4af37] p-2 text-[#d4af37] transition-colors hover:bg-[#d4af37]/10 hover:text-[#f5f5f0] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#d4af37] md:hidden"
            aria-label="Open navigation menu"
            aria-controls="mobile-navigation"
            :aria-expanded="mobileMenuOpen"
            @click="mobileMenuOpen = true"
            @keydown.esc.window="closeMobileMenu"
        >
            <Menu class="size-6" aria-hidden="true" />
        </button>
    </nav>

    <Transition name="mobile-menu">
        <div v-if="mobileMenuOpen" class="mobile-menu-layer md:hidden">
            <button
                type="button"
                class="mobile-menu-backdrop"
                aria-label="Close navigation menu"
                @click="closeMobileMenu"
            />
            <aside
                id="mobile-navigation"
                class="mobile-menu-panel"
                role="dialog"
                aria-modal="true"
                aria-label="Site navigation"
            >
                <div class="mobile-menu-header">
                    <h2>Menu</h2>
                    <button
                        type="button"
                        class="mobile-menu-close"
                        aria-label="Close navigation menu"
                        @click="closeMobileMenu"
                    >
                        <X class="size-5" aria-hidden="true" />
                    </button>
                </div>
                <nav class="mobile-menu-links" aria-label="Mobile navigation">
                    <a href="#about" @click="closeMobileMenu">About</a>
                    <a href="#skills" @click="closeMobileMenu">Skills</a>
                    <a href="#projects" @click="closeMobileMenu">Projects</a>
                    <a href="#contact" @click="closeMobileMenu">Contact</a>
                    <Link href="/login" @click="closeMobileMenu">Log in</Link>
                </nav>
            </aside>
        </div>
    </Transition>

    <!-- HOME SECTION -->
    <section class="intro" id="home">
        <img src="/images/profile.jpg" alt="Erika Aguillon">
        <h1>Erika Aguillon</h1>
        <p>
            I am a BS Information Systems student who is interested
            in coding and is striving to improve.
        </p>
        <h2>Learning by Doing, Growing by Creating</h2>
        <a href="#about" class="button">Learn More About Me</a>
    </section>

    <!-- ABOUT ME SECTION -->
    <section id="about">
        <h2>About Me</h2>
        <p>
            I am a 4th year BS Information Systems student who is interested
            in technology and learning how to create useful websites
            and digital solutions.
        </p>

        <h3>Hobbies and Interests</h3>
        <ul>
            <li>Dancing</li>
            <li>Listening to music</li>
            <li>Watching movies</li>
        </ul>

        <h3>Academic Background</h3>
        <p>College Undergraduate</p>
    </section>

    <!-- SKILLS SECTION -->
    <section id="skills">
        <h2>My Skills</h2>

        <div class="skills-container">
            <div class="skill-card">
                <h3>HTML</h3>
                <p>Creating a structure</p>
            </div>

            <div class="skill-card">
                <h3>CSS</h3>
                <p>Designing and styling</p>
            </div>

            <div class="skill-card">
                <h3>JavaScript</h3>
                <p>Adding interaction and functionality</p>
            </div>

            <div class="skill-card">
                <h3>PHP</h3>
                <p>Creating dynamic web applications.</p>
            </div>

            <div class="skill-card">
                <h3>Database</h3>
                <p>Managing and organizing data using databases</p>
            </div>

            <div class="skill-card">
                <h3>Frontend Design</h3>
                <p>Creating simple and user-friendly interfaces</p>
            </div>
        </div>
    </section>

    <!-- PROJECTS SECTION -->
    <section id="projects">
        <h2>My Projects</h2>

        <!-- Shows projects saved from your Manage Projects Dashboard -->
        <div v-if="props.projects.length > 0" class="projects-container">
            <div
                v-for="project in props.projects"
                :key="project.id"
                class="project-card"
            >
                <h3>{{ project.title }}</h3>
                <p>{{ project.description }}</p>

                <div class="project-technologies">
                    <strong>Category:</strong>
                    <ul class="tech-list">
                        <li>{{ project.category }}</li>
                    </ul>
                </div>

                <a
                    v-if="project.project_url"
                    :href="project.project_url"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="project-button"
                >
                    View Project
                </a>
            </div>
        </div>

        <div v-else class="projects-container">
            <p>No projects have been added yet.</p>
        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section id="contact">
        <h2>Contact Me</h2>
        <p>Have a question or want to connect? Feel free to send me a message!</p>

        <form class="contact-form" @submit.prevent="submitContact">
            <label for="name">Name</label>
            <input
                v-model="contactForm.name"
                type="text"
                id="name"
                name="name"
                placeholder="Enter your name"
                required
            />
            <InputError :message="contactForm.errors.name" />

            <label for="email">Email</label>
            <input
                v-model="contactForm.email"
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                required
            />
            <InputError :message="contactForm.errors.email" />

            <label for="subject">Subject</label>
            <input
                v-model="contactForm.subject"
                type="text"
                id="subject"
                name="subject"
                placeholder="Enter your subject"
                required
            />
            <InputError :message="contactForm.errors.subject" />

            <label for="message">Message</label>
            <textarea
                v-model="contactForm.message"
                id="message"
                name="message"
                rows="5"
                placeholder="Enter your message here"
                required
            ></textarea>
            <InputError :message="contactForm.errors.message" />

            <p
                v-if="successMessage"
                class="rounded-md border border-[#d4af37] p-3 text-[#d4af37]"
                aria-live="polite"
            >
                {{ successMessage }}
            </p>

            <button type="submit" :disabled="contactForm.processing">
                {{ contactForm.processing ? 'Sending...' : 'Send Message' }}
            </button>
        </form>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <p>&copy; Erika Aguillon. All Rights Reserved.</p>
    </footer>
</template>

<style scoped>
.mobile-menu-layer {
    position: fixed;
    inset: 0;
    z-index: 1100;
}

.mobile-menu-backdrop {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    border: 0;
    background: rgb(0 0 0 / 70%);
    cursor: pointer;
}

.mobile-menu-panel {
    position: absolute;
    inset-block: 0;
    right: 0;
    width: min(20rem, 85vw);
    overflow-y: auto;
    padding: 1.5rem;
    border-left: 1px solid #d4af37;
    background: #0a0a0a;
    box-shadow: -1rem 0 2.5rem rgb(0 0 0 / 35%);
    color: #f5f5f0;
}

.mobile-menu-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.5rem;
    color: #d4af37;
}

.mobile-menu-header h2 {
    margin: 0;
    color: inherit;
    font-size: 1.25rem;
}

.mobile-menu-close {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #d4af37;
    border-radius: 0.375rem;
    padding: 0.5rem;
    background: transparent;
    color: #d4af37;
    cursor: pointer;
}

.mobile-menu-close:hover {
    background: rgb(212 175 55 / 10%);
    color: #f5f5f0;
}

.mobile-menu-links {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.mobile-menu-links a {
    display: block;
    border: 1px solid transparent;
    border-radius: 0.375rem;
    padding: 0.75rem 1rem;
    color: #d4af37;
    font-weight: 600;
    text-decoration: none;
    transition: background-color 150ms ease, color 150ms ease, border-color 150ms ease;
}

.mobile-menu-links a:hover,
.mobile-menu-links a:focus-visible {
    border-color: #d4af37;
    background: rgb(212 175 55 / 10%);
    color: #f5f5f0;
    outline: none;
}

.mobile-menu-enter-active,
.mobile-menu-leave-active {
    transition: opacity 180ms ease;
}

.mobile-menu-enter-active .mobile-menu-panel,
.mobile-menu-leave-active .mobile-menu-panel {
    transition: transform 220ms ease;
}

.mobile-menu-enter-from,
.mobile-menu-leave-to {
    opacity: 0;
}

.mobile-menu-enter-from .mobile-menu-panel,
.mobile-menu-leave-to .mobile-menu-panel {
    transform: translateX(100%);
}

@media (prefers-reduced-motion: reduce) {
    .mobile-menu-enter-active,
    .mobile-menu-leave-active,
    .mobile-menu-enter-active .mobile-menu-panel,
    .mobile-menu-leave-active .mobile-menu-panel {
        transition-duration: 0.01ms;
    }
}
</style>