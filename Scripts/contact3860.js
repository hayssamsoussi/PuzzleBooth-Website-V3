angular.module('partybox', []).controller('pbMain', function($scope, $http) {
    $scope.cart_class = "template-index";
    $scope.request = {
        Product: 'Select Product'
    };
    $scope.response_success = false;
    $scope.sendMail = function() {
        if ($scope.request.Product == "Select Product") {
            return;
        }
        $scope.waiting = true;
        $http({
            method: 'POST',
            url: '/SendRequest',
            data: $scope.request,
        }).then(function(data) {
            $scope.waiting = false;
            $scope.response_success = true;
            $scope.request = {
                Product: 'Select Product'
            };
        }, function(error) {
            $scope.status = 'Unable to send request: ' + error.message;
            $scope.waiting = false;
        });
    };
    $scope.openForm = function(str) {
        $scope.cart_class = "template-index cart-opened";
        $scope.request.Product = str;
    }
    $scope.closeForm = function() {
        $scope.cart_class = "template-index";
        $scope.response_success = false;
    }
}).directive('myDatepicker', function() {
    return {
        restrict: 'A',
        require: 'ngModel',
        link: function(scope, element, attrs, ngModelCtrl) {
            var selectDate = element.datepicker({
                dateFormat: 'yy-mm-dd',
                onSelect: function(date) {
                    ngModelCtrl.$setViewValue(date);
                    scope.$apply();
                }
            }).on('changeDate', function(ev) {
                selectDate.hide();
                ngModelCtrl.$setViewValue(element.val());
                scope.$apply();
            });
        }
    }
});