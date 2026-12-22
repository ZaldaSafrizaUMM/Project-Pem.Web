/*
 * IMPLEMENTASI WEEK 4 - REST API & FETCH API (SINGLE PAGE / DYNAMIC APPLICATION - SHIFT)
 * - Week 4 Task 01: Connect to API (fetch API & parsing JSON)
 * - Week 4 Task 02: Display API Data (DOM manipulation dinamis dari API ke interface SHIFT)
 * - Week 4 Task 03: Handle API State (feedback loading spinner, success data, error handling & tombol Coba Lagi)
 */

import { createClient } from '@supabase/supabase-js';

// =========================================================================
// WEEK 4 - TASK 01: Connect to API (Fetch API & Parsing JSON)
// Menghubungkan aplikasi SHIFT ke endpoint REST API & mem-parsing data JSON
// =========================================================================
// WEEK 13 - SWEEP: sumber data kini endpoint aplikasi sendiri (bukan layanan cloud lama)
const SUPABASE_URL = (typeof window !== 'undefined' ? window.location.origin : '') + '/shift-api';
const SUPABASE_ANON_KEY = 'shift-local';

export const supabase = createClient(SUPABASE_URL, SUPABASE_ANON_KEY);
export default supabase;

