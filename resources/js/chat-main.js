import { initSidebar } from './chat/sidebar.js';
import { initContactLogic } from './chat/contact.js';
import { initAddressBook } from './chat/address-book.js';
import { initFutureFeatures } from './chat/future-feature.js';
import { initProfileModal } from './chat/profile.js'
import { initFriendSearch } from './chat/friend-search.js';
import { initChatSender } from './chat/chat-sender.js';
import { initGroupCreate, initGroupMembersView, initContactTabs } from './chat/group-chat.js';
import './bootstrap.js';

document.addEventListener('DOMContentLoaded', () => {
    initSidebar();
    initContactLogic();
    initAddressBook();
    initFutureFeatures();
    initProfileModal();
    initFriendSearch();
    initChatSender();
    // Tính năng mới
    initContactTabs();
    initGroupCreate();
    initGroupMembersView();
});