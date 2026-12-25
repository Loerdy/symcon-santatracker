# SantaTracker

[Deutsch](README.md) | English

A tile that shows where Santa is right now and when he will arrive at your home.

## Contents

1. [Features](#1-features)
2. [Requirements](#2-requirements)
3. [Compatibility](#3-compatibility)
4. [Installation](#4-installation)
5. [Settings](#5-settings)
6. [Status variables](#6-status-variables)
7. [Visualization](#7-visualization)
8. [PHP functions](#8-php-functions)
9. [Troubleshooting](#9-troubleshooting)
10. [Data sources and license](#10-data-sources-and-license)

## 1. Features

- Calculates Santa's position every second, directly in the tile
- Calculates the arrival time and distance for your home
- Optionally shifts the whole route so that he arrives at nightfall or at a fixed time
- Includes its own route with 400 places and works without an internet connection
- Optionally creates variables, for example for your own automations on Christmas Eve
- Optionally turns into a New Year countdown after Christmas

## 2. Requirements

- Symcon 8.1 or later
- Tile visualization

## 3. Compatibility

No device or user account is needed. All texts are available in German and English.

## 4. Installation

In Module Control, click "+" and add `https://github.com/Loerdy/symcon-santatracker`. Then add an instance of "SantaTracker".

## 5. Settings

| Setting | Default | Description |
| --- | --- | --- |
| Use position of the Location core instance | on | Your home is the position set in "Location". Changes there are applied immediately. |
| Home | empty | Your own position. Only visible if the position from "Location" is not used. |
| Arrival time | According to the route | See the next table |
| Arrival at home on Christmas Eve | 18:00 | Your preferred time. Only visible with "Own time". Times before 12:00 noon refer to the night before December 25. |
| Let it snow on the tile | off | Snow falls over the tile. Not shown on devices with reduced motion enabled. |
| Create variables | off | Creates three variables, see [Status variables](#6-status-variables). |
| Create variables for New Year | off | Creates five variables with the time until New Year, see [Status variables](#6-status-variables). Also works without the New Year countdown in the tile. |
| Show a New Year countdown after Christmas | off | The tile switches to the New Year countdown and back again by itself. The following settings are only visible when this is on. |
| Design | New Year wave | See [New Year countdown](#new-year-countdown) |
| Image | none | Media object with your image (JPEG, PNG, GIF or WebP up to 2 MB). Only visible with "Own image". |
| Darken image | 30 % | 0 to 80 %. Makes the countdown easier to read on bright images. Only visible with "Own image". |
| Show from | December 26 | December 25, 26 or 27. On December 25, the tile only switches once Santa is back at the North Pole. |
| New Year greeting up to and including | January 1 | January 1, 2 or 6. After that, the Santa Tracker returns. |
| Fireworks | on | Small fireworks on the world map and large ones during the first hour of the year. Not shown on devices with reduced motion enabled. |
| Skyline, clock and own image: switch to the world map as soon as the new year begins somewhere | off | In Germany, this is at 11:00 on New Year's Eve. The world map then stays until the end of the New Year greeting. Has no effect with the New Year wave. |

| Arrival time | Meaning |
| --- | --- |
| According to the route | The time at which the route comes closest to your home. In Germany, this is roughly between 22:00 and 23:15. |
| At nightfall | End of nautical twilight on December 24, calculated from your position. In Berlin, for example, this is 17:21. The whole route shifts accordingly. |
| Own time | The whole route shifts to match your preferred time. |

## 6. Status variables

The variables only exist while the respective setting is switched on. They are updated at every full minute and deleted when you switch the setting off.

**Create variables**

| Ident | Name | Type | Description |
| --- | --- | --- | --- |
| Position | Location | String | Current or next place |
| Arrival | Arrival | Integer | Arrival at your home as a timestamp |
| Distance | Distance (km) | Integer | Distance to your home |

**Create variables for New Year**

| Ident | Name | Type | Description |
| --- | --- | --- | --- |
| NewYearCountdown | Time until New Year | String | Remaining time as text, e.g. "6 days 3 h 12 min" |
| NewYearDays | New Year: days | Integer | Full days until New Year |
| NewYearHours | New Year: hours | Integer | Remaining hours, 0 to 23 |
| NewYearMinutes | New Year: minutes | Integer | Remaining minutes, 0 to 59 |
| NewYearDate | New Year | Integer | New Year, midnight, as a timestamp |

The countdown runs all year. From midnight, days, hours and minutes are 0 and the text reads "Happy New Year". This lasts until the end of the New Year greeting, then the countdown to the next New Year begins.

## 7. Visualization

The tile adapts to its size. In large views from about 900 × 500 pixels, the text floats over the map at the top right. It moves to another corner while it would cover the sleigh or your home. From Symcon 9.1, the maximized tile also shows the map. Older versions show Symcon's list view there.

### New Year countdown

![Three of the designs of the New Year countdown: world map, skyline and clock](../imgs/neujahr.png)

| Design | Description |
| --- | --- |
| New Year wave (world map) | The lights come on place by place as the new year begins there, next to the countdown for your home. |
| Skyline | Large countdown above a city at night. More and more windows light up towards midnight. |
| Clock | Shows the current time. The golden ring fills up until the new year. |
| Own image | Large countdown on your own photo. If the image is missing or unsuitable, the skyline appears. |

**Setting up your own image:** Add a media object of type image to the object tree and upload the photo. Then choose "Own image" in the instance and select the media object. The image fills the whole tile, and the edges are cropped depending on its shape. About 1600 pixels in width are enough for wall panels. If you replace the image in the media object, the tile updates by itself.

The tile counts in days and hours until 24 hours before midnight, then in seconds. It uses the clock and time zone of the Symcon server.

Use "Preview the turn of the year" in the instance configuration to see New Year's Eve in advance. The preview runs for one minute in every open tile: 20 seconds of time lapse from the morning of New Year's Eve, 15 seconds of countdown and 25 seconds of New Year. The tile then switches back by itself. If switching to the world map is enabled, the preview starts with this moment in real time. It uses the saved settings, and the New Year countdown does not have to be switched on.

## 8. PHP functions

`void SANTA_Refresh(int $InstanceID)`
Updates the tile and the variables. Also used by the timer.

`void SANTA_UpdateVariables(int $InstanceID)`
Updates all existing status variables. Also used by the timer.

```php
SANTA_Refresh(12345);
```

## 9. Troubleshooting

| Problem | Solution |
| --- | --- |
| "No home position available" | Set a position in the "Location" core instance or select your own position in the instance. |
| It does not snow | Check whether reduced motion is enabled on the display device. |
| There are no fireworks | Check that "Fireworks" is switched on and whether reduced motion is enabled on the display device. |
| The New Year countdown does not appear | Check that "Show a New Year countdown after Christmas" is switched on and that the date set in "Show from" has been reached. |
| The skyline appears instead of your own image | See the note below the image selection: the image is missing, larger than 2 MB or in an unsuitable format, for example HEIC from an iPhone. |
| The preview does not start | Open the tile in the visualization first, then press the button. |
| The maximized tile only shows a list | The map is only available there from Symcon 9.1. |

## 10. Data sources and license

The route was created for this module, and the numbers of presents are made up. Places and map outlines come from [Natural Earth](https://www.naturalearthdata.com) (public domain). The module is released under the [MIT License](../LICENSE).
