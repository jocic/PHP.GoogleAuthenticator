#!/bin/bash

###################################################################
# Script Author: Djordje Jocic                                    #
# Script Year: 2026                                               #
# Script License: MIT License (MIT)                               #
# =============================================================== #
# Personal Website: http://www.djordjejocic.com/                  #
# =============================================================== #
# Permission is hereby granted, free of charge, to any person     #
# obtaining a copy of this software and associated documentation  #
# files (the "Software"), to deal in the Software without         #
# restriction, including without limitation the rights to use,    #
# copy, modify, merge, publish, distribute, sublicense, and/or    #
# sell copies of the Software, and to permit persons to whom the  #
# Software is furnished to do so, subject to the following        #
# conditions.                                                     #
# --------------------------------------------------------------- #
# The above copyright notice and this permission notice shall be  #
# included in all copies or substantial portions of the Software. #
# --------------------------------------------------------------- #
# THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, #
# EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES #
# OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND        #
# NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT     #
# HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY,    #
# WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, RISING     #
# FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR   #
# OTHER DEALINGS IN THE SOFTWARE.                                 #
###################################################################

##################
# Core Variables #
##################

source_dir="$(cd -- "$(dirname -- "$0")" && pwd -P)"

composer_version="$(ls -hr "$source_dir/../other/composer" | tr -s " " | head -n 1)"
composer_location="$source_dir/../other/composer/$composer_version/composer.phar"

###################
# Probe Variables #
###################

probe_php="$(which php 2>/dev/null)"
probe_composer="$(ls "$composer_location" 2>/dev/null)"

#########
# Logic #
#########


if [ -z "$probe_php" ]; then
    echo "Error: You don't have PHP installed on your machine." && exit 1
elif [ -z "$probe_composer" ]; then
    echo "Error: Composer executable is missing." && exit 1
fi

php "$composer_location" "$@" && exit $?
