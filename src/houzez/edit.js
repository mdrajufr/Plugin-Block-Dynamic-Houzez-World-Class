import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { 
    PanelBody, 
    RangeControl, 
    SelectControl, 
    ToggleControl,
    TextControl,
    __experimentalDivider as Divider,
    BaseControl,
    ButtonGroup,
    Button
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';

export default function Edit({ attributes, setAttributes }) {
    const { 
        postsToShow,
        order,
        orderBy,
        layout,
        columns,
        showFeatured,
        showPrice,
        showLocation,
        showSize,
        showBedrooms,
        showBathrooms,
        showGarage,
        showYearBuilt,
        showAgent,
        showStatus,
        showTaxonomies,
        showExcerpt,
        excerptLength,
        showMeta,
        showMap,
        imageSize,
        pricePrefix,
        sizeSuffix,
        categoryFilter,
        statusFilter,
        featuredOnly
    } = attributes;

    const blockProps = useBlockProps();

    // Order by options
    const orderByOptions = [
        { label: __('Date', 'houzez'), value: 'date' },
        { label: __('Last Modified', 'houzez'), value: 'modified' },
        { label: __('Title', 'houzez'), value: 'title' },
        { label: __('Price', 'houzez'), value: 'price' },
        { label: __('Size', 'houzez'), value: 'size' }
    ];

    // Order options
    const orderOptions = [
        { label: __('Descending (Newest/High to Low)', 'houzez'), value: 'DESC' },
        { label: __('Ascending (Oldest/Low to High)', 'houzez'), value: 'ASC' }
    ];

    // Layout options
    const layoutOptions = [
        { label: __('Grid', 'houzez'), value: 'grid' },
        { label: __('List', 'houzez'), value: 'list' },
        { label: __('Masonry', 'houzez'), value: 'masonry' },
        { label: __('Carousel', 'houzez'), value: 'carousel' }
    ];

    // Image size options
    const imageSizeOptions = [
        { label: __('Thumbnail', 'houzez'), value: 'thumbnail' },
        { label: __('Medium', 'houzez'), value: 'medium' },
        { label: __('Medium Large', 'houzez'), value: 'medium_large' },
        { label: __('Large', 'houzez'), value: 'large' },
        { label: __('Full', 'houzez'), value: 'full' }
    ];

    // Get order description
    const getOrderDescription = () => {
        if (orderBy === 'price' || orderBy === 'size') {
            return order === 'DESC' ? __('Highest to Lowest', 'houzez') : __('Lowest to Highest', 'houzez');
        }
        return order === 'DESC' ? __('Newest First', 'houzez') : __('Oldest First', 'houzez');
    };

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Layout & Display', 'houzez')} initialOpen={true}>
                    <SelectControl
                        label={__('Layout Type', 'houzez')}
                        value={layout}
                        options={layoutOptions}
                        onChange={(value) => setAttributes({ layout: value })}
                    />
                    
                    {layout !== 'list' && (
                        <RangeControl
                            label={__('Number of Columns', 'houzez')}
                            value={columns}
                            onChange={(value) => setAttributes({ columns: value })}
                            min={1}
                            max={6}
                        />
                    )}
                    
                    <RangeControl
                        label={__('Properties to Display', 'houzez')}
                        value={postsToShow}
                        onChange={(value) => setAttributes({ postsToShow: value })}
                        min={1}
                        max={50}
                    />
                    
                    <SelectControl
                        label={__('Featured Image Size', 'houzez')}
                        value={imageSize}
                        options={imageSizeOptions}
                        onChange={(value) => setAttributes({ imageSize: value })}
                    />
                </PanelBody>

                <PanelBody title={__('Sorting & Filtering', 'houzez')} initialOpen={false}>
                    <BaseControl label={__('Sort Properties By', 'houzez')}>
                        <SelectControl
                            value={orderBy}
                            options={orderByOptions}
                            onChange={(value) => setAttributes({ orderBy: value })}
                        />
                    </BaseControl>
                    
                    <BaseControl label={__('Sort Order', 'houzez')} help={getOrderDescription()}>
                        <ButtonGroup>
                            <Button
                                isPrimary={order === 'DESC'}
                                isSecondary={order !== 'DESC'}
                                onClick={() => setAttributes({ order: 'DESC' })}
                            >
                                {__('Descending', 'houzez')}
                            </Button>
                            <Button
                                isPrimary={order === 'ASC'}
                                isSecondary={order !== 'ASC'}
                                onClick={() => setAttributes({ order: 'ASC' })}
                            >
                                {__('Ascending', 'houzez')}
                            </Button>
                        </ButtonGroup>
                    </BaseControl>

                    <Divider />
                    
                    <ToggleControl
                        label={__('Show Only Featured Properties', 'houzez')}
                        checked={featuredOnly}
                        onChange={(value) => setAttributes({ featuredOnly: value })}
                        help={__('Display only properties marked as featured', 'houzez')}
                    />
                    
                    <TextControl
                        label={__('Filter by Category', 'houzez')}
                        value={categoryFilter}
                        onChange={(value) => setAttributes({ categoryFilter: value })}
                        placeholder={__('Enter category slug...', 'houzez')}
                        help={__('Filter by property type category slug', 'houzez')}
                    />
                    
                    <TextControl
                        label={__('Filter by Status', 'houzez')}
                        value={statusFilter}
                        onChange={(value) => setAttributes({ statusFilter: value })}
                        placeholder={__('Enter status slug...', 'houzez')}
                        help={__('Filter by property status slug', 'houzez')}
                    />
                </PanelBody>

                <PanelBody title={__('Property Information', 'houzez')} initialOpen={false}>
                    <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '10px' }}>
                        <ToggleControl
                            label={__('Price', 'houzez')}
                            checked={showPrice}
                            onChange={(value) => setAttributes({ showPrice: value })}
                        />
                        <ToggleControl
                            label={__('Location', 'houzez')}
                            checked={showLocation}
                            onChange={(value) => setAttributes({ showLocation: value })}
                        />
                        <ToggleControl
                            label={__('Featured Badge', 'houzez')}
                            checked={showFeatured}
                            onChange={(value) => setAttributes({ showFeatured: value })}
                        />
                        <ToggleControl
                            label={__('Excerpt', 'houzez')}
                            checked={showExcerpt}
                            onChange={(value) => setAttributes({ showExcerpt: value })}
                        />
                        <ToggleControl
                            label={__('Agent', 'houzez')}
                            checked={showAgent}
                            onChange={(value) => setAttributes({ showAgent: value })}
                        />
                        <ToggleControl
                            label={__('Status', 'houzez')}
                            checked={showStatus}
                            onChange={(value) => setAttributes({ showStatus: value })}
                        />
                    </div>

                    {showPrice && (
                        <TextControl
                            label={__('Price Prefix', 'houzez')}
                            value={pricePrefix}
                            onChange={(value) => setAttributes({ pricePrefix: value })}
                            help={__('Currency symbol or prefix', 'houzez')}
                        />
                    )}
                    
                    {showExcerpt && (
                        <RangeControl
                            label={__('Excerpt Length', 'houzez')}
                            value={excerptLength}
                            onChange={(value) => setAttributes({ excerptLength: value })}
                            min={10}
                            max={100}
                        />
                    )}
                </PanelBody>

                <PanelBody title={__('Property Details', 'houzez')} initialOpen={false}>
                    <BaseControl>
                        <ToggleControl
                            label={__('Show Property Meta', 'houzez')}
                            checked={showMeta}
                            onChange={(value) => setAttributes({ showMeta: value })}
                        />
                    </BaseControl>
                    
                    {showMeta && (
                        <div style={{ 
                            display: 'grid', 
                            gridTemplateColumns: '1fr 1fr', 
                            gap: '10px',
                            marginTop: '10px'
                        }}>
                            <ToggleControl
                                label={__('Bedrooms', 'houzez')}
                                checked={showBedrooms}
                                onChange={(value) => setAttributes({ showBedrooms: value })}
                            />
                            <ToggleControl
                                label={__('Bathrooms', 'houzez')}
                                checked={showBathrooms}
                                onChange={(value) => setAttributes({ showBathrooms: value })}
                            />
                            <ToggleControl
                                label={__('Size', 'houzez')}
                                checked={showSize}
                                onChange={(value) => setAttributes({ showSize: value })}
                            />
                            <ToggleControl
                                label={__('Garage', 'houzez')}
                                checked={showGarage}
                                onChange={(value) => setAttributes({ showGarage: value })}
                            />
                            <ToggleControl
                                label={__('Year Built', 'houzez')}
                                checked={showYearBuilt}
                                onChange={(value) => setAttributes({ showYearBuilt: value })}
                            />
                            <ToggleControl
                                label={__('Taxonomies', 'houzez')}
                                checked={showTaxonomies}
                                onChange={(value) => setAttributes({ showTaxonomies: value })}
                            />
                        </div>
                    )}
                    
                    {showSize && (
                        <TextControl
                            label={__('Size Unit', 'houzez')}
                            value={sizeSuffix}
                            onChange={(value) => setAttributes({ sizeSuffix: value })}
                            help={__('Unit for property size (sq ft, m², etc.)', 'houzez')}
                        />
                    )}
                </PanelBody>

                <PanelBody title={__('Advanced', 'houzez')} initialOpen={false}>
                    <ToggleControl
                        label={__('Show Map', 'houzez')}
                        checked={showMap}
                        onChange={(value) => setAttributes({ showMap: value })}
                        help={__('Display property location map', 'houzez')}
                    />
                </PanelBody>
            </InspectorControls>

            <div {...blockProps}>
                <div className="houzez-block-preview">
                    <div className="houzez-block-preview-header">
                        <div className="houzez-block-preview-icon">
                            <span className="dashicons dashicons-admin-home"></span>
                        </div>
                        <div className="houzez-block-preview-title">
                            <h3>{__('Property Listings', 'houzez')}</h3>
                            <div className="houzez-block-preview-badges">
                                <span className="houzez-badge houzez-badge-layout">{layout}</span>
                                {featuredOnly && (
                                    <span className="houzez-badge houzez-badge-featured">
                                        <span className="dashicons dashicons-star-filled"></span>
                                        {__('Featured Only', 'houzez')}
                                    </span>
                                )}
                                <span className="houzez-badge houzez-badge-count">
                                    {postsToShow} {__('Properties', 'houzez')}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div className="houzez-block-preview-content">
                        <div className="houzez-preview-config">
                            <div className="houzez-config-item">
                                <strong>{__('Sort:', 'houzez')}</strong> 
                                {orderBy === 'date' ? __('Date', 'houzez') :
                                 orderBy === 'modified' ? __('Last Modified', 'houzez') :
                                 orderBy === 'title' ? __('Title', 'houzez') :
                                 orderBy === 'price' ? __('Price', 'houzez') : __('Size', 'houzez')}
                                <span className="houzez-config-order">({getOrderDescription()})</span>
                            </div>
                            {layout !== 'list' && (
                                <div className="houzez-config-item">
                                    <strong>{__('Columns:', 'houzez')}</strong> {columns}
                                </div>
                            )}
                            <div className="houzez-config-item">
                                <strong>{__('Image Size:', 'houzez')}</strong> 
                                {imageSize === 'thumbnail' ? __('Thumbnail', 'houzez') :
                                 imageSize === 'medium' ? __('Medium', 'houzez') :
                                 imageSize === 'medium_large' ? __('Medium Large', 'houzez') :
                                 imageSize === 'large' ? __('Large', 'houzez') : __('Full', 'houzez')}
                            </div>
                        </div>

                        <div className={`houzez-properties-preview houzez-preview-${layout} houzez-columns-${columns}`}>
                            {[...Array(Math.min(postsToShow, 4))].map((_, index) => (
                                <div key={index} className="houzez-property-preview-card">
                                    <div className="houzez-property-preview-image">
                                        {showFeatured && (
                                            <div className="houzez-property-featured-tag">
                                                {__('Featured', 'houzez')}
                                            </div>
                                        )}
                                    </div>
                                    
                                    <div className="houzez-property-preview-details">
                                        <div className="houzez-property-preview-title">
                                            {__('Modern Family Home', 'houzez')}
                                        </div>
                                        
                                        {showLocation && (
                                            <div className="houzez-property-preview-location">
                                                <span className="dashicons dashicons-location"></span>
                                                {__('123 Main Street, City', 'houzez')}
                                            </div>
                                        )}
                                        
                                        {showPrice && (
                                            <div className="houzez-property-preview-price">
                                                {pricePrefix}350,000
                                            </div>
                                        )}
                                        
                                        {showMeta && (
                                            <div className="houzez-property-preview-meta">
                                                {showBedrooms && (
                                                    <span className="houzez-meta-item">
                                                        <span className="dashicons dashicons-bed-alt"></span>
                                                        3 {__('Beds', 'houzez')}
                                                    </span>
                                                )}
                                                {showBathrooms && (
                                                    <span className="houzez-meta-item">
                                                        <span className="dashicons dashicons-bath"></span>
                                                        2 {__('Baths', 'houzez')}
                                                    </span>
                                                )}
                                                {showSize && (
                                                    <span className="houzez-meta-item">
                                                        <span className="dashicons dashicons-editor-expand"></span>
                                                        1,850 {sizeSuffix}
                                                    </span>
                                                )}
                                            </div>
                                        )}
                                        
                                        {showExcerpt && (
                                            <div className="houzez-property-preview-excerpt">
                                                {__('Beautiful modern home with spacious rooms and updated kitchen...', 'houzez')}
                                            </div>
                                        )}
                                        
                                        <div className="houzez-property-preview-footer">
                                            {showAgent && (
                                                <div className="houzez-property-agent">
                                                    <strong>{__('Agent:', 'houzez')}</strong> {__('John Smith', 'houzez')}
                                                </div>
                                            )}
                                            {showStatus && (
                                                <div className="houzez-property-status">
                                                    <span className="houzez-status-badge">{__('For Sale', 'houzez')}</span>
                                                </div>
                                            )}
                                        </div>
                                    </div>
                                </div>
                            ))}
                        </div>
                        
                        {postsToShow > 4 && (
                            <div className="houzez-preview-more">
                                + {postsToShow - 4} {__('more properties will be displayed...', 'houzez')}
                            </div>
                        )}
                    </div>

                    <div className="houzez-block-preview-footer">
                        <div className="houzez-preview-help">
                            <span className="dashicons dashicons-info"></span>
                            {__('This is a preview. Actual properties will be displayed on the frontend.', 'houzez')}
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}