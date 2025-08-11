import { Controller } from "@hotwired/stimulus"

// Connects to data-controller="request-list"
export default class extends Controller {
    static targets = ["searchInput", "statusFilters", "tableBody", "loading"]
    static values = { requests: Array }

    connect() {
        this.filteredRequests = [...this.requestsValue]
        this.searchTerm = ""
        this.statusFilters = new Set([0, 1, 2, 3, 4, 5]) // Default active statuses
        this.sortColumn = "tnr"
        this.sortDirection = "asc"
    }

    search(event) {
        this.searchTerm = event.target.value.toLowerCase()
        this.filterAndSort()
    }

    filterByStatus(event) {
        const status = parseInt(event.target.dataset.status)
        
        if (event.target.checked) {
            this.statusFilters.add(status)
        } else {
            this.statusFilters.delete(status)
        }
        
        this.filterAndSort()
    }

    sort(event) {
        const field = event.target.dataset.field
        
        if (this.sortColumn === field) {
            this.sortDirection = this.sortDirection === "asc" ? "desc" : "asc"
        } else {
            this.sortColumn = field
            this.sortDirection = "asc"
        }
        
        this.updateSortIcons(event.target)
        this.filterAndSort()
    }

    updateSortIcons(clickedHeader) {
        // Reset all sort icons
        this.element.querySelectorAll('.sortable i').forEach(icon => {
            icon.className = 'bi bi-arrow-down-up'
        })
        
        // Update clicked header icon
        const icon = clickedHeader.querySelector('i')
        if (icon) {
            icon.className = this.sortDirection === 'asc' ? 'bi bi-arrow-down' : 'bi bi-arrow-up'
        }
    }

    filterAndSort() {
        this.showLoading()
        
        // Filter requests
        this.filteredRequests = this.requestsValue.filter(request => {
            const matchesStatus = this.statusFilters.has(request.status)
            const matchesSearch = this.searchTerm === "" || 
                request.title.toLowerCase().includes(this.searchTerm) ||
                request.tnr.toLowerCase().includes(this.searchTerm) ||
                request.customer?.name?.toLowerCase().includes(this.searchTerm) ||
                request.requestor?.displayName?.toLowerCase().includes(this.searchTerm)
            
            return matchesStatus && matchesSearch
        })
        
        // Sort requests
        this.filteredRequests.sort((a, b) => {
            let aValue = this.getFieldValue(a, this.sortColumn)
            let bValue = this.getFieldValue(b, this.sortColumn)
            
            if (typeof aValue === 'string') {
                aValue = aValue.toLowerCase()
                bValue = bValue.toLowerCase()
            }
            
            if (this.sortDirection === 'asc') {
                return aValue > bValue ? 1 : -1
            } else {
                return aValue < bValue ? 1 : -1
            }
        })
        
        this.updateTable()
        this.hideLoading()
    }

    getFieldValue(request, field) {
        switch (field) {
            case 'tnr': return request.tnr
            case 'title': return request.title
            case 'customer': return request.customer?.name || ''
            case 'requestor': return request.requestor?.company?.name || ''
            case 'createdBy': return request.requestor?.displayName || ''
            case 'createdAt': return new Date(request.createdAt).getTime()
            default: return ''
        }
    }

    updateTable() {
        if (this.filteredRequests.length === 0) {
            this.tableBodyTarget.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">
                        Aucune demande trouvée
                    </td>
                </tr>
            `
            return
        }
        
        this.tableBodyTarget.innerHTML = this.filteredRequests.map(request => `
            <tr data-request-id="${request.id}" style="cursor: pointer" data-action="click->request-list#viewRequest">
                <td><code>${this.highlightText(request.tnr)}</code></td>
                <td class="text-ellipsis" title="${request.title}">${this.highlightText(request.title)}</td>
                <td class="text-ellipsis">${this.highlightText(request.customer?.name || '')}</td>
                <td class="text-center">
                    <span class="badge status-badge ${request.statusClass}">${request.statusLabel}</span>
                </td>
                <td>${this.highlightText(request.requestor?.company?.name || '')}</td>
                <td>${this.highlightText(request.requestor?.displayName || 'N/A')}</td>
                <td>${new Date(request.createdAt).toLocaleDateString('fr-FR', { 
                    day: '2-digit', month: '2-digit', year: 'numeric', 
                    hour: '2-digit', minute: '2-digit' 
                })}</td>
                <td>
                    <a href="/requests/${request.id}" class="btn btn-primary btn-sm">
                        <i class="bi bi-eye"></i>
                    </a>
                </td>
            </tr>
        `).join('')
    }

    highlightText(text) {
        if (!this.searchTerm || !text) return text
        
        const regex = new RegExp(`(${this.searchTerm})`, 'gi')
        return text.replace(regex, '<span class="search-highlight">$1</span>')
    }

    viewRequest(event) {
        // Don't navigate if clicking on action buttons
        if (event.target.closest('.btn')) return
        
        const requestId = event.currentTarget.dataset.requestId
        window.location.href = `/requests/${requestId}`
    }

    showLoading() {
        this.loadingTarget.classList.remove('d-none')
        this.tableBodyTarget.classList.add('d-none')
    }

    hideLoading() {
        this.loadingTarget.classList.add('d-none')
        this.tableBodyTarget.classList.remove('d-none')
    }
}