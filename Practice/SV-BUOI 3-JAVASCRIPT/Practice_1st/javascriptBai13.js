function a_plus_b(form) {
    a = parseFloat(form.a.value)
    b = parseFloat(form.b.value)
    c = a + b
    form.ans.value = c
}

function a_minus_b(form) {
    a = parseFloat(form.a.value)
    b = parseFloat(form.b.value)
    c = a - b
    form.ans.value = c
}

function a_times_b(form) {
    a = parseFloat(form.a.value)
    b = parseFloat(form.b.value)
    c = a * b
    form.ans.value = c
}

function a_divide_b(form) {
    a = parseFloat(form.a.value)
    b = parseFloat(form.b.value)
    c = a / b
    form.ans.value = c
}

function a_pow_b(form) {
    a = parseFloat(form.a.value)
    b = parseFloat(form.b.value)
    c = Math.pow(a, b)
    form.ans.value = c
}

function a_sqrt_b(form) {
    a = parseFloat(form.a.value)
    b = parseFloat(form.b.value)
    c = Math.sqrt(a, b)
    form.ans.value = c
}