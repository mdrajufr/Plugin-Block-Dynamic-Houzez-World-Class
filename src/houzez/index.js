import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import Edit from './edit';
import './style.scss';

registerBlockType('create-block/houzez', {
    apiVersion: 3,
    
    title: __('Houzez Properties', 'houzez'),
    description: __('Display property listings with advanced real estate features.', 'houzez'),
    category: 'widgets',
    icon: 'admin-home',
    example: {},
    supports: {
        html: false,
        align: ['wide', 'full'],
        spacing: {
            margin: true,
            padding: true,
        },
        color: {
            text: true,
            background: true,
        },
        typography: {
            fontSize: true,
            lineHeight: true,
        },
    },
    
    attributes: {
        postsToShow: {
            type: 'number',
            default: 6
        },
        order: {
            type: 'string',
            default: 'DESC'
        },
        orderBy: {
            type: 'string',
            default: 'date'
        },
        layout: {
            type: 'string',
            default: 'grid'
        },
        columns: {
            type: 'number',
            default: 3
        },
        showFeatured: {
            type: 'boolean',
            default: true
        },
        showPrice: {
            type: 'boolean',
            default: true
        },
        showLocation: {
            type: 'boolean',
            default: true
        },
        showSize: {
            type: 'boolean',
            default: true
        },
        showBedrooms: {
            type: 'boolean',
            default: true
        },
        showBathrooms: {
            type: 'boolean',
            default: true
        },
        showGarage: {
            type: 'boolean',
            default: true
        },
        showYearBuilt: {
            type: 'boolean',
            default: true
        },
        showAgent: {
            type: 'boolean',
            default: true
        },
        showStatus: {
            type: 'boolean',
            default: true
        },
        showTaxonomies: {
            type: 'boolean',
            default: true
        },
        showExcerpt: {
            type: 'boolean',
            default: true
        },
        excerptLength: {
            type: 'number',
            default: 20
        },
        showMeta: {
            type: 'boolean',
            default: true
        },
        showMap: {
            type: 'boolean',
            default: false
        },
        imageSize: {
            type: 'string',
            default: 'medium_large'
        },
        pricePrefix: {
            type: 'string',
            default: '$'
        },
        sizeSuffix: {
            type: 'string',
            default: 'sq ft'
        },
        categoryFilter: {
            type: 'string',
            default: ''
        },
        statusFilter: {
            type: 'string',
            default: ''
        },
        featuredOnly: {
            type: 'boolean',
            default: false
        }
    },

    edit: Edit,

    save: function Save() {
        return null; // Server-side rendering
    },
});