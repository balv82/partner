import { Controller } from "@hotwired/stimulus"

// Connects to data-controller="navbar"
export default class extends Controller {
    connect() {
        // Highlight current navigation item based on URL
        this.highlightCurrentNavigation()
    }

    highlightCurrentNavigation() {
        const currentPath = window.location.pathname
        const navLinks = this.element.querySelectorAll('.nav-link')
        
        navLinks.forEach(link => {
            const href = link.getAttribute('href')
            if (href && currentPath.startsWith(href) && href !== '/') {
                link.classList.add('active')
            } else if (href === '/' && currentPath === '/') {
                link.classList.add('active')
            } else {
                link.classList.remove('active')
            }
        })
    }
}