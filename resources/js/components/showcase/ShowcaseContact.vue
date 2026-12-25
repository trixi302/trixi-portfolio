<script setup lang="ts">
import { type SharedData } from '@/types';
import { router, usePage } from '@inertiajs/vue3';
import { CheckCircle2 } from 'lucide-vue-next';
import { ref } from 'vue';

interface ContactFields {
    [key: string]: string;
    sender_name: string;
    sender_email: string;
    subject: string;
    body: string;
}

interface FormKitHandle {
    setErrors: (formErrors: string[], inputErrors?: Record<string, string | string[]>) => void;
    reset: () => void;
}

const page = usePage<SharedData>();
const sending = ref(false);
const sentNotice = ref<string | null>(null);

const values = ref<ContactFields>({
    sender_name: '',
    sender_email: '',
    subject: '',
    body: '',
});

function sendMessage(fields: ContactFields, node?: FormKitHandle): void {
    sending.value = true;
    sentNotice.value = null;

    router.post(route('contact.send'), fields, {
        preserveScroll: true,
        onSuccess: () => {
            sentNotice.value = page.props.notice ?? 'Message sent! Thank you for getting in touch.';
            node?.reset();
        },
        onError: (errors) => {
            node?.setErrors([], errors);
        },
        onFinish: () => {
            sending.value = false;
        },
    });
}
</script>

<template>
    <section id="contact" class="bg-white px-4 py-14 text-center sm:px-6">
        <div class="mx-auto max-w-lg">
            <h2 class="text-2xl font-bold text-[#420b2b] sm:text-3xl">Contact Me</h2>
            <p class="mt-2 text-sm text-slate-600">
                Leave a message and it will go straight to Trixi's private inbox.
            </p>

            <div class="mt-8 rounded-xl border border-[#420b2b] bg-white p-6 text-left shadow-sm sm:p-7">
                <div
                    v-if="sentNotice"
                    class="mb-4 flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800"
                >
                    <CheckCircle2 class="size-4 shrink-0" />
                    <span>{{ sentNotice }}</span>
                </div>

                <FormKit
                    v-model="values"
                    type="form"
                    :actions="false"
                    :incomplete-message="false"
                    @submit="sendMessage"
                >
                    <div class="space-y-4">
                        <FormKit
                            type="text"
                            name="sender_name"
                            label="Name"
                            placeholder="Enter your name"
                        />
                        <FormKit
                            type="email"
                            name="sender_email"
                            label="Email"
                            placeholder="Enter your email"
                        />
                        <FormKit
                            type="text"
                            name="subject"
                            label="Subject"
                            placeholder="Subject"
                        />
                        <FormKit
                            type="textarea"
                            name="body"
                            label="Message"
                            rows="4"
                            placeholder="Write your message..."
                        />

                        <button
                            type="submit"
                            :disabled="sending"
                            class="w-full rounded-lg bg-[#420b2b] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-pink-200 hover:text-[#420b2b] disabled:opacity-60"
                        >
                            {{ sending ? 'Sending...' : 'Send' }}
                        </button>
                    </div>
                </FormKit>
            </div>
        </div>
    </section>
</template>
