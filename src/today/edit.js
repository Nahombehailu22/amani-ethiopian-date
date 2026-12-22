// Classic JSX runtime keeps the build compatible with WordPress 6.3-6.5,
// which do not register the react-jsx-runtime script.
/* @jsxRuntime classic */
/* @jsx createElement */
/* @jsxFrag Fragment */
import { createElement, Fragment } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	DatePicker,
	PanelBody,
	RadioControl,
	SelectControl,
	ToggleControl,
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

import { previewLabel } from './convert';

export default function Edit( { attributes, setAttributes } ) {
	const { dateSource, fixedDate, language, showGregorian } = attributes;
	const blockProps = useBlockProps();
	const label =
		dateSource === 'fixed' ? previewLabel( fixedDate, language ) : null;

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Date', 'ethiopian-date-block' ) }>
					<RadioControl
						label={ __( 'Date to show', 'ethiopian-date-block' ) }
						selected={ dateSource }
						options={ [
							{
								label: __(
									'Today (site timezone)',
									'ethiopian-date-block'
								),
								value: 'today',
							},
							{
								label: __(
									'A fixed date',
									'ethiopian-date-block'
								),
								value: 'fixed',
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { dateSource: value } )
						}
					/>
					{ dateSource === 'fixed' && (
						<>
							<DatePicker
								currentDate={
									fixedDate ? `${ fixedDate }T12:00:00` : null
								}
								onChange={ ( value ) =>
									setAttributes( {
										fixedDate: value
											? value.slice( 0, 10 )
											: '',
									} )
								}
							/>
							<p>
								{ label ||
									__(
										'Pick a Gregorian date.',
										'ethiopian-date-block'
									) }
							</p>
						</>
					) }
				</PanelBody>
				<PanelBody title={ __( 'Display', 'ethiopian-date-block' ) }>
					<SelectControl
						__nextHasNoMarginBottom
						label={ __( 'Month names', 'ethiopian-date-block' ) }
						value={ language }
						options={ [
							{
								label: __(
									'Amharic (Ge’ez script)',
									'ethiopian-date-block'
								),
								value: 'am',
							},
							{
								label: __(
									'English (transliterated)',
									'ethiopian-date-block'
								),
								value: 'en',
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { language: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Also show the Gregorian date',
							'ethiopian-date-block'
						) }
						checked={ showGregorian }
						onChange={ ( value ) =>
							setAttributes( { showGregorian: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<ServerSideRender
					block="ethiopian-date-block/today"
					attributes={ attributes }
				/>
			</div>
		</>
	);
}
