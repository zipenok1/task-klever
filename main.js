async function loadServices() {
    try {
        const response = await fetch('api.php?action=get_all')
        const services = await response.json()
        
        if (Array.isArray(services)) {
            displayServices(services)
            populateServiceSelect(services)
        } else {
            showError('Ошибка загрузки услуг')
        }
    } catch (error) {
        console.error('Ошибка:', error)
        showError('Не удалось загрузить услуги')
    }
}

function displayServices(services) {
    const container = document.getElementById('services-list')
    
    if (!services.length) {
        container.innerHTML = '<p>Услуги временно недоступны</p>'
        return
    }
    
    let html = '<div class="services-grid">'
    
    services.forEach(service => {
        html += `
            <a href="service.php?id=${service.id}" class="service-card">
                <h3 class="service-title">${service.title}</h3>
                <p class="service-description">${service.shortDescription}</p>
                <div class="service-price">${service.formattedPrice}</div>
            </a>
        `
    })
    
    html += '</div>'
    container.innerHTML = html
}

function populateServiceSelect(services) {
    const select = document.getElementById('service')
    if (!select) return
    
    services.forEach(service => {
        const option = document.createElement('option')
        option.value = service.id
        option.textContent = `${service.title} (${service.formattedPrice})`
        select.appendChild(option)
    })
}


async function loadService(serviceId) {
    try {
        const response = await fetch(`api.php?action=get_one&id=${serviceId}`)
        const service = await response.json()
        
        if (service.error) {
            showServiceError(service.error)
        } else {
            displayService(service)
        }
    } catch (error) {
        console.error('Ошибка:', error)
        showServiceError('Не удалось загрузить информацию об услуге')
    }
}

function displayService(service) {
    const container = document.getElementById('service-details')
    
    container.innerHTML = `
        <div class="service-detail">
            <h1 class="service-detail-title">${service.title}</h1>
            <div class="service-detail-price">${service.formattedPrice}</div>
            <div class="service-full-description">${service.description}</div>
    `
}

function showServiceError(message) {
    const container = document.getElementById('service-details')
    container.innerHTML = `<p class="error">${message}</p>`
}


function setupForm() {
    const form = document.getElementById('application-form')
    if (!form) return
    
    form.addEventListener('submit', async function(event) {
        event.preventDefault()
        
        const formData = {
            name: document.getElementById('name').value.trim(),
            phone: document.getElementById('phone').value.trim(),
            email: document.getElementById('email')?.value.trim() || '',
            serviceId: document.getElementById('service-id')?.value || 
                       document.getElementById('service')?.value || ''
        }
        
        const errors = validateForm(formData)
        
        if (Object.keys(errors).length > 0) {
            showErrors(errors)
        } else {
            hideErrors()
            await submitForm(formData)
        }
    });
}

function validateForm(data) {
    const errors = {}
    
    if (!data.name) {
        errors.name = 'Введите имя'
    }
    
    if (!data.phone) {
        errors.phone = 'Введите телефон'
    } else if (!/^[\d\s\-\+\(\)]+$/.test(data.phone)) {
        errors.phone = 'Неверный формат телефона'
    }
    
    if (data.email && !isValidEmail(data.email)) {
        errors.email = 'Неверный формат email'
    }
    
    return errors
}

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)
}

function showErrors(errors) {
    hideErrors()
    
    for (const [field, message] of Object.entries(errors)) {
        const errorElement = document.getElementById(`${field}-error`)
        if (errorElement) {
            errorElement.textContent = message
        }
    }
}

function hideErrors() {
    const errorElements = document.querySelectorAll('.error')
    errorElements.forEach(element => {
        element.textContent = ''
    })
}

async function submitForm(data) {
    try {
        const response = await fetch('api.php?action=submit_application', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data)
        })
        
        const result = await response.json()
        
        if (result.success) {
            showMessage('Заявка отправлена! Мы свяжемся с вами в ближайшее время.', 'success')
            document.getElementById('application-form').reset()
        } else {
            showMessage('Ошибка отправки: ' + (result.error || 'Неизвестная ошибка'), 'error')
        }
    } catch (error) {
        console.error('Ошибка:', error)
        showMessage('Ошибка отправки. Пожалуйста, попробуйте еще раз.', 'error')
    }
}

function showMessage(text, type) {
    const messageElement = document.getElementById('form-message')
    if (messageElement) {
        messageElement.textContent = text
        messageElement.className = `message ${type}`
        
        setTimeout(() => {
            messageElement.className = 'message'
        }, 5000)
    }
}

function showError(text) {
    const container = document.getElementById('services-list')
    if (container) {
        container.innerHTML = `<p class="error">${text}</p>`
    }
}