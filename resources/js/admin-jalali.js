import '../css/admin-jalali.css'

const persian = { calendar: 'persian', timeZone: 'UTC' }
const monthDay = new Intl.DateTimeFormat('fa-IR', { ...persian, day: 'numeric', numberingSystem: 'latn' })
const monthTitle = new Intl.DateTimeFormat('fa-IR', { ...persian, year: 'numeric', month: 'long' })
const displayDate = new Intl.DateTimeFormat('fa-IR', { ...persian, dateStyle: 'short' })
const fullDate = new Intl.DateTimeFormat('fa-IR', { ...persian, dateStyle: 'full' })
const digits = new Intl.NumberFormat('fa-IR', { useGrouping: false })
const tehranClock = new Intl.DateTimeFormat('en-GB', {
    timeZone: 'Asia/Tehran', year: 'numeric', month: '2-digit', day: '2-digit',
    hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23',
})

function tehranNow() {
    const { year, month, day, hour, minute, second } = Object.fromEntries(
        tehranClock.formatToParts().map(({ type, value }) => [type, value]),
    )
    return { date: `${year}-${month}-${day}`, time: `${hour}:${minute}:${second}` }
}

// Gregorian dates here represent calendar days, independent of the browser's timezone.
const asDay = (value) => new Date(`${value}T00:00:00Z`)
const isoDay = (date) => date.toISOString().slice(0, 10)
const shiftDays = (date, days) => new Date(date.getTime() + days * 86_400_000)
const firstOfMonth = (date) => shiftDays(date, 1 - Number(monthDay.format(date)))

window.adminJalaliPicker = (state, hasTime) => ({
    state,
    open: false,
    monthStart: null,
    today: tehranNow().date,

    get selectedDate() {
        return this.state?.slice(0, 10) || ''
    },

    get selectedTime() {
        return this.state?.slice(11, 19) || ''
    },

    get displayDate() {
        return this.selectedDate ? displayDate.format(asDay(this.selectedDate)) : 'انتخاب تاریخ شمسی'
    },

    get heading() {
        return this.monthStart ? monthTitle.format(this.monthStart) : ''
    },

    get days() {
        if (!this.monthStart) return []

        const offset = (this.monthStart.getUTCDay() + 1) % 7
        const firstCell = shiftDays(this.monthStart, -offset)
        const nextMonth = firstOfMonth(shiftDays(this.monthStart, 32))
        const cellCount = Math.ceil((nextMonth - firstCell) / (7 * 86_400_000)) * 7

        return Array.from({ length: cellCount }, (_, index) => {
            const day = shiftDays(firstCell, index)
            return {
                value: isoDay(day),
                label: digits.format(Number(monthDay.format(day))),
                fullDate: fullDate.format(day),
                inMonth: day >= this.monthStart && day < nextMonth,
            }
        })
    },

    toggle() {
        if (this.open) {
            this.close()
            return
        }

        this.today = tehranNow().date
        this.monthStart = firstOfMonth(asDay(this.selectedDate || this.today))
        this.open = true
    },

    close(restoreFocus = false) {
        this.open = false
        if (restoreFocus) this.$refs.trigger.focus()
    },

    move(months) {
        for (let index = 0; index < Math.abs(months); index++) {
            this.monthStart = firstOfMonth(shiftDays(this.monthStart, months > 0 ? 32 : -1))
        }
    },

    select(date) {
        this.state = hasTime ? `${date} ${this.selectedTime || tehranNow().time}` : date
        this.close(true)
    },

    setTime(input) {
        if (!input.value) {
            input.value = this.selectedTime
            return
        }

        const time = input.value.length === 5 ? `${input.value}:00` : input.value
        this.state = `${this.selectedDate} ${time}`
    },
})
