import { Controller } from "@hotwired/stimulus"

// Connects to data-controller="workflow-transitions"
export default class extends Controller {
    static values = { requestId: String }

    async transition(event) {
        const transitionName = event.target.dataset.transitionName
        const button = event.target
        
        // Disable button and show loading state
        button.disabled = true
        const originalText = button.innerHTML
        button.innerHTML = '<span class="loading-spinner"></span> Processing...'
        
        try {
            const response = await fetch(`/requests/${this.requestIdValue}/transition`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ name: transitionName })
            })
            
            if (!response.ok) {
                throw new Error('Transition failed')
            }
            
            // Show success message
            this.showToast('La transition a été effectuée avec succès !', 'success')
            
            // Reload page to show updated state
            window.location.reload()
            
        } catch (error) {
            console.error('Transition error:', error)
            this.showToast('La transition n\'a pas pu être effectuée !', 'error')
            
            // Restore button
            button.disabled = false
            button.innerHTML = originalText
        }
    }
    
    showToast(message, type = 'info') {
        // Create toast element
        const toast = document.createElement('div')
        toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`
        toast.style.cssText = 'top: 80px; right: 20px; z-index: 1050; min-width: 300px;'
        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `
        
        document.body.appendChild(toast)
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (toast && toast.parentNode) {
                toast.parentNode.removeChild(toast)
            }
        }, 5000)
    }
}