<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Users as UsersIcon, Plus, Shield, Edit2, Trash2 } from 'lucide-vue-next';

type User = {
    id: number;
    name: string;
    email: string;
    role: 'superadmin' | 'admin' | 'customer';
    created_at: string;
};

type Props = {
    users: User[];
    total: number;
};

const page = usePage();

const props = computed(() => page.props as unknown as Props || {
    users: [],
    total: 0,
});

const showCreateForm = ref(false);
const selectedRole = ref<Record<number, string>>({});
const deletingUserId = ref<number | null>(null);

const createForm = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: 'admin',
});

const roleColors = {
    superadmin: 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300',
    admin: 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300',
    customer: 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300',
};

const roleLabels = {
    superadmin: 'Super Admin',
    admin: 'Admin (Barber)',
    customer: 'Customer',
};

const submitCreateForm = () => {
    createForm.post('/users', {
        onSuccess: () => {
            createForm.reset();
            showCreateForm.value = false;
        },
    });
};

const updateRole = (user: User) => {
    if (!selectedRole.value[user.id]) {
        selectedRole.value[user.id] = user.role;
        return;
    }

    router.post(`/users/${user.id}/role`, {
        role: selectedRole.value[user.id],
    }, {
        onSuccess: () => {
            selectedRole.value[user.id] = '';
        },
    });
};

const deleteUser = (user: User) => {
    if (confirm(`Are you sure you want to delete ${user.name}? This action cannot be undone.`)) {
        deletingUserId.value = user.id;
        router.delete(`/users/${user.id}`, {
            onFinish: () => {
                deletingUserId.value = null;
            },
        });
    }
};
</script>

<template>
    <Head title="User Management" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <!-- Page Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold">User Management</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Manage users and assign roles ({{ props.total }} total users)
                </p>
            </div>
            <Button 
                size="lg" 
                class="gap-2"
                @click="showCreateForm = !showCreateForm"
            >
                <Plus class="h-5 w-5" />
                {{ showCreateForm ? 'Cancel' : 'New User' }}
            </Button>
        </div>

        <!-- Create User Form -->
        <div v-if="showCreateForm" class="rounded-xl border border-border/60 bg-card/50 p-6 shadow-sm dark:bg-slate-900/50">
            <div class="mb-6 flex items-center gap-3">
                <div class="rounded-lg bg-blue-100 p-2 dark:bg-blue-900/30">
                    <UsersIcon class="h-6 w-6 text-blue-600 dark:text-blue-400" />
                </div>
                <h2 class="text-xl font-bold">Create New User</h2>
            </div>
            <form @submit.prevent="submitCreateForm" class="space-y-5">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="space-y-2.5">
                        <label class="text-sm font-semibold text-neutral-900 dark:text-white">Full Name</label>
                        <input
                            v-model="createForm.name"
                            type="text"
                            class="w-full rounded-lg border-neutral-300 bg-white px-4 py-2.5 text-sm outline-none transition-all duration-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-900 dark:text-white dark:placeholder-neutral-400"
                            placeholder="John Doe"
                        />
                        <p v-if="createForm.errors.name" class="text-xs text-destructive">{{ createForm.errors.name }}</p>
                    </div>

                    <div class="space-y-2.5">
                        <label class="text-sm font-semibold text-neutral-900 dark:text-white">Email Address</label>
                        <input
                            v-model="createForm.email"
                            type="email"
                            class="w-full rounded-lg border-neutral-300 bg-white px-4 py-2.5 text-sm outline-none transition-all duration-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-900 dark:text-white dark:placeholder-neutral-400"
                            placeholder="john@example.com"
                        />
                        <p v-if="createForm.errors.email" class="text-xs text-destructive">{{ createForm.errors.email }}</p>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="space-y-2.5">
                        <label class="text-sm font-semibold text-neutral-900 dark:text-white">Password</label>
                        <input
                            v-model="createForm.password"
                            type="password"
                            class="w-full rounded-lg border-neutral-300 bg-white px-4 py-2.5 text-sm outline-none transition-all duration-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-900 dark:text-white dark:placeholder-neutral-400"
                            placeholder="••••••••"
                        />
                        <p v-if="createForm.errors.password" class="text-xs text-destructive">{{ createForm.errors.password }}</p>
                    </div>

                    <div class="space-y-2.5">
                        <label class="text-sm font-semibold text-neutral-900 dark:text-white">Confirm Password</label>
                        <input
                            v-model="createForm.password_confirmation"
                            type="password"
                            class="w-full rounded-lg border-neutral-300 bg-white px-4 py-2.5 text-sm outline-none transition-all duration-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-900 dark:text-white dark:placeholder-neutral-400"
                            placeholder="••••••••"
                        />
                        <p v-if="createForm.errors.password_confirmation" class="text-xs text-destructive">{{ createForm.errors.password_confirmation }}</p>
                    </div>
                </div>

                <div class="space-y-2.5">
                    <label class="text-sm font-semibold text-neutral-900 dark:text-white">Role</label>
                    <select
                        v-model="createForm.role"
                        class="w-full rounded-lg border-neutral-300 bg-white px-4 py-2.5 text-sm outline-none transition-all duration-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-900 dark:text-white"
                    >
                        <option value="superadmin">Super Admin</option>
                        <option value="admin">Admin (Barber)</option>
                        <option value="customer">Customer</option>
                    </select>
                    <p v-if="createForm.errors.role" class="text-xs text-destructive">{{ createForm.errors.role }}</p>
                </div>

                <div class="flex gap-3 pt-4">
                    <Button type="submit" :disabled="createForm.processing">
                        {{ createForm.processing ? 'Creating...' : 'Create User' }}
                    </Button>
                    <Button
                        type="button"
                        variant="outline"
                        @click="showCreateForm = false"
                        :disabled="createForm.processing"
                    >
                        Cancel
                    </Button>
                </div>
            </form>
        </div>

        <!-- Users Table -->
        <div class="rounded-xl border border-border/60 bg-card/50 shadow-sm dark:bg-slate-900/50">
            <div class="p-6 pb-0">
                <h2 class="text-lg font-bold">All Users</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-border/50">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold text-foreground">Name</th>
                            <th class="px-6 py-4 text-left font-semibold text-foreground">Email</th>
                            <th class="px-6 py-4 text-left font-semibold text-foreground">Role</th>
                            <th class="px-6 py-4 text-left font-semibold text-foreground">Joined</th>
                            <th class="px-6 py-4 text-right font-semibold text-foreground">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr 
                            v-for="user in (props.users || [])" 
                            :key="user.id" 
                            class="border-b border-border/30 transition-colors hover:bg-muted/50"
                        >
                            <td class="px-6 py-4 font-medium">{{ user.name }}</td>
                            <td class="px-6 py-4 text-muted-foreground">{{ user.email }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-semibold"
                                    :class="roleColors[user.role]"
                                >
                                    <Shield class="h-3.5 w-3.5" />
                                    {{ roleLabels[user.role] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-muted-foreground">{{ user.created_at }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <select
                                        v-model="selectedRole[user.id]"
                                        @change="updateRole(user)"
                                        class="rounded-lg border border-border/60 bg-background px-3 py-2 text-xs outline-none transition-all focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:bg-slate-900/50"
                                    >
                                        <option value="">Change role...</option>
                                        <option value="superadmin">Super Admin</option>
                                        <option value="admin">Admin (Barber)</option>
                                        <option value="customer">Customer</option>
                                    </select>

                                    <Button
                                        variant="ghost"
                                        size="sm"
                                        class="text-destructive hover:bg-destructive/10"
                                        @click="deleteUser(user)"
                                        :disabled="deletingUserId === user.id"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </Button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!props.users || props.users.length === 0">
                            <td colspan="5" class="px-6 py-8 text-center text-muted-foreground">
                                No users found
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
