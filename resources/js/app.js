import collapse from '@alpinejs/collapse';
import focus from '@alpinejs/focus';
import Alpine from 'alpinejs';
import announcements from './components/announcements';
import carousel from './components/carousel';
import communityTax from './components/community-tax';
import countUp from './components/count-up';
import imageField from './components/image-field';
import siteHeader from './components/site-header';

Alpine.plugin(collapse);
Alpine.plugin(focus);

Alpine.data('announcements', announcements);
Alpine.data('carousel', carousel);
Alpine.data('communityTax', communityTax);
Alpine.data('countUp', countUp);
Alpine.data('imageField', imageField);
Alpine.data('siteHeader', siteHeader);

Alpine.start();
