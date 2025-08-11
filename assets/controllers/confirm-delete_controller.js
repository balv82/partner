import { Controller } from "@hotwired/stimulus"

// Connects to data-controller="confirm-delete"
export default class extends Controller {
    static values = { 
        message: { type: String, default: "Êtes-vous sûr de vouloir supprimer cet élément ?" },
        url: String 
    }

    delete(event) {
        event.preventDefault()
        
        if (!confirm(this.messageValue)) {
            return
        }
        
        const url = this.urlValue || this.element.dataset.url
        if (!url) {
            console.error('No URL specified for delete action')
            return
        }
        
        this.performDelete(url, event.target)
    }
    
    async performDelete(url, trigger) {
        const originalContent = trigger.innerHTML
        trigger.innerHTML = '<span class="loading-spinner"></span>'
        trigger.disabled = true
        
        try {
            const response = await fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json'
                }
            })
            
            if (!response.ok) {
                throw new Error('Delete failed')
            }
            
            // Remove the row or element
            const row = trigger.closest('tr') || trigger.closest('.card') || trigger.closest('.item')
            if (row) {
                row.remove()
            }
            
            this.showToast('Élément supprimé avec succès', 'success')
            
        } catch (error) {
            console.error('Delete error:', error)
            this.showToast('Erreur lors de la suppression', 'error')
            
            // Restore button
            trigger.innerHTML = originalContent
            trigger.disabled = false
        }
    }
    
    showToast(message, type = 'info') {
        const toast = document.createElement('div')
        toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`
        toast.style.cssText = 'top: 80px; right: 20px; z-index: 1050; min-width: 300px;'
        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `
        
        document.body.appendChild(toast)
        
        setTimeout(() => {
            if (toast && toast.parentNode) {
                toast.parentNode.removeChild(toast)
            }
        }, 5000)
    }
}